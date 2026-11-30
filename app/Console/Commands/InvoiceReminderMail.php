<?php
 
namespace App\Console\Commands;
 
use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\User;
use App\Models\InvoiceReminderLog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
 
class InvoiceReminderMail extends Command
{
    protected $signature = 'invoice:reminder';
    protected $description = 'Send invoice reminder emails to assigned users on weekdays';
 
    public function handle()
    {
        $this->info("Invoice Reminder Cron Started at " . now());
       
        // Skip weekends (Saturday = 6, Sunday = 0)
        if (Carbon::now()->dayOfWeek === Carbon::SATURDAY || Carbon::now()->dayOfWeek === Carbon::SUNDAY) {
            $this->info("Skipping email - Today is weekend");
            return;
        }
       
        // Fetch pending invoices: updated_at < today (yesterday or older)
        // Excludes deleted (status = 0), QC pending (status = 8), and completed (status = 100)
        $yesterday = Carbon::now()->subDay()->endOfDay();
       
        $pendingInvoices = Invoice::where('status', '!=', 0)
            // ->where('status', '!=', 8)
            ->where('status', '!=', 100)
            ->where('qc_verified', '!=', 1)
            ->where('updated_at', '<=', $yesterday)
            ->whereNotNull('assigned_to')
            ->whereNull('deleted_at')
            ->get();
       
        $this->info("Total pending invoices (excluding QC and completed): " . $pendingInvoices->count());
       
        // Group by assigned user
        $groupedByUser = [];
       
        foreach ($pendingInvoices as $invoice) {
            $userId = $invoice->assigned_to;
            if (!isset($groupedByUser[$userId])) {
                $groupedByUser[$userId] = [];
            }
            $groupedByUser[$userId][] = $invoice;
        }
       
        $this->info("Found " . count($groupedByUser) . " users with pending invoices");
 
        if (empty($groupedByUser)) {
            $this->warn("No pending invoices found");
            return;
        }
 
        foreach ($groupedByUser as $userId => $invoices) {
            $user = User::find($userId);
           
            if (!$user || !$user->email) {
                $this->warn("User not found or no email for ID: $userId");
                continue;
            }
 
            // Get or create reminder log for this user
            $reminderLog = InvoiceReminderLog::where('user_id', $userId)->first();
           
            if (!$reminderLog) {
                $reminderLog = InvoiceReminderLog::create([
                    'user_id' => $userId,
                    'reminder_day' => 0,
                    'last_invoice_ids' => json_encode([]),
                    'last_sent_date' => null
                ]);
            }
           
            // Calculate the oldest updated_at days for this user's invoices
            $oldestDays = 0;
            foreach ($invoices as $invoice) {
                $daysSinceUpdate = Carbon::parse($invoice->updated_at)->startOfDay()->diffInDays(Carbon::now()->startOfDay());
                if ($daysSinceUpdate > $oldestDays) {
                    $oldestDays = $daysSinceUpdate;
                }
            }
           
            // Check if we should send email today
            $today = Carbon::today();
            if ($reminderLog->last_sent_date && $reminderLog->last_sent_date->isSameDay($today)) {
                $this->info("Skipping {$user->email} - Already sent today");
                continue;
            }
           
            // Check if current pending tickets are NEW or OLD
            // Compare invoice IDs with previously tracked IDs to detect new tickets
            if ($reminderLog->last_sent_date) {
                $currentInvoiceIds = collect($invoices)->pluck('id')->sort()->values()->toArray();
                $previousInvoiceIds = $reminderLog->last_invoice_ids ? json_decode($reminderLog->last_invoice_ids, true) : [];
                
                // If none of the current tickets existed in the previous reminder, all are new
                $commonIds = array_intersect($currentInvoiceIds, $previousInvoiceIds);
                
                if (empty($commonIds)) {
                    $this->info("Resetting reminder for {$user->email} - All tickets are new");
                    $reminderLog->reminder_day = 0;
                }
            }
           
            // Increment reminder day
            $reminderDay = $reminderLog->reminder_day + 1;
           
            // Validate prerequisites for Day 3+
            if ($reminderDay >= 3 && !$user->supervisor) {
                $this->warn("Day 3+: Skipping {$user->email} - No supervisor");
                continue;
            }
           
            $this->info("Day $reminderDay: Sending to {$user->email} (" . count($invoices) . " tickets)");
           
            // Calculate max days for header display
            $maxDaysPending = 0;
            foreach ($invoices as $invoice) {
                $daysSinceUpdate = Carbon::parse($invoice->updated_at)->startOfDay()->diffInDays(Carbon::now()->startOfDay());
                if ($daysSinceUpdate > $maxDaysPending) {
                    $maxDaysPending = $daysSinceUpdate;
                }
            }
           
            $ticketsData = $this->prepareTicketsData(collect($invoices), $reminderDay);
            $ticketsData['max_days_pending'] = $maxDaysPending;
           
            try {
                $this->sendReminderEmail($user, $ticketsData, $maxDaysPending);
               
                // Update reminder log
                $reminderLog->reminder_day = $reminderDay;
                $reminderLog->last_sent_date = Carbon::today();
                $reminderLog->last_invoice_ids = json_encode(collect($invoices)->pluck('id')->sort()->values()->toArray());
                $reminderLog->save();
               
                $this->info("✓ Day $reminderDay email sent");
            } catch (\Exception $e) {
                $this->error("✗ Day $reminderDay email failed: " . $e->getMessage());
            }
           
            sleep(10);
        }
 
        $this->info("Invoice Reminder Cron Completed at " . now());
    }
 
    private function prepareTicketsData($invoices, $reminderDay = null)
    {
        $data = [
            'day_0_3' => [],
            'day_4_7' => [],
            'day_7_plus' => []
        ];
 
        foreach ($invoices as $invoice) {
            $daysOld = Carbon::parse($invoice->updated_at)->startOfDay()->diffInDays(Carbon::now()->startOfDay());
           
            $ticketInfo = [
                'id' => $invoice->id,
                'ticket_number' => $invoice->ticket_id ?? $invoice->id,
                'days_old' => $daysOld
            ];
 
            // Always categorize by actual age based on updated_at
            if ($daysOld <= 3) {
                $data['day_0_3'][] = $ticketInfo;
            } elseif ($daysOld <= 7) {
                $data['day_4_7'][] = $ticketInfo;
            } else {
                $data['day_7_plus'][] = $ticketInfo;
            }
        }
 
        return $data;
    }
 
    private function sendReminderEmail($user, $ticketsData, $reminderDay)
    {
        $ccEmails = $this->getCCEmails($user, $reminderDay);
       
        if ($reminderDay == 1) {
            $subject = "1st Reminder: Pending Invoices Require Your Action";
        } elseif ($reminderDay == 2) {
            $subject = "2nd Reminder: Pending Invoices Require Your Action";
        } elseif ($reminderDay == 3) {
            $subject = "3rd Reminder: Pending Invoices - Supervisor Notified";
        } elseif ($reminderDay == 4) {
            $subject = "4th Reminder: Pending Invoices - Supervisor Notified";
        } elseif ($reminderDay == 5) {
            $subject = "5th Reminder: Pending Invoices - Supervisor Notified";
        } else {
            $subject = "{$reminderDay}th Reminder: Pending Invoices - Supervisor Notified";
        }
       
        $this->info("Email Subject: $subject");
       
        Mail::send('emails.invoice_reminder', [
            'name' => $user->name,
            'ticketsData' => $ticketsData,
            'reminderDay' => $reminderDay
        ], function ($message) use ($user, $ccEmails, $subject) {
            $message->to($user->email)
                    ->subject($subject);
           
            if (!empty($ccEmails)) {
                $message->cc($ccEmails);
            }
             $message->bcc("vendorinvoices@hepl.com");
        });
 
        $ccList = !empty($ccEmails) ? implode(', ', $ccEmails) : 'None';
        \Log::info("Email sent to {$user->email} | Subject: $subject | CC: $ccList");
    }
 
    private function getCCEmails($user, $reminderDay)
    {
        $ccEmails = [];
 
        // Day 3+: Add supervisor only
        if ($reminderDay >= 3 && $user->supervisor) {
            $supervisor = User::find($user->supervisor);
            if ($supervisor && $supervisor->email) {
                $ccEmails[] = $supervisor->email;
            }
        }
 
        return array_unique($ccEmails);
    }
}