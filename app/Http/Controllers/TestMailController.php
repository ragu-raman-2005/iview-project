<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class TestMailController extends Controller
{
    public function testInvoiceReminder()
    {
        $output = [];
        
        // Check pending invoices
        $pendingInvoices = Invoice::where('status', 'pending')
            ->whereNotNull('assigned_to')
            ->get();
        
        $output['total_pending_invoices'] = $pendingInvoices->count();
        $output['grouped_by_user'] = $pendingInvoices->groupBy('assigned_to')->count();
        
        // Get user details
        $groupedInvoices = $pendingInvoices->groupBy('assigned_to');
        $output['users'] = [];
        
        foreach ($groupedInvoices as $assignedTo => $invoices) {
            $user = User::find($assignedTo);
            
            if ($user) {
                $output['users'][] = [
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'ticket_count' => $invoices->count(),
                    'supervisor_id' => $user->supervisor,
                    'dh_id' => $user->dh_id
                ];
            }
        }
        
        // Test mail sending
        if ($groupedInvoices->count() > 0) {
            $firstUser = User::find($groupedInvoices->keys()->first());
            
            if ($firstUser && $firstUser->email) {
                try {
                    Mail::raw('Test email from Invoice Reminder System', function ($message) use ($firstUser) {
                        $message->to($firstUser->email)
                                ->subject('Test Invoice Reminder');
                    });
                    
                    $output['test_email_sent'] = true;
                    $output['test_email_to'] = $firstUser->email;
                } catch (\Exception $e) {
                    $output['test_email_error'] = $e->getMessage();
                }
            }
        }
        
        return response()->json($output, 200, [], JSON_PRETTY_PRINT);
    }
}
