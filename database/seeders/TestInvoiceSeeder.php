<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Invoice;
use Carbon\Carbon;

class TestInvoiceSeeder extends Seeder
{
    public function run()
    {
        // Get first user or create test user
        $user = User::first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Test User',
                'email' => 'testuser@example.com',
                'password' => bcrypt('password'),
                'role' => 1,
                'employee_code' => 'EMP001'
            ]);
        }

        // Create test invoices with different ages
        Invoice::create([
            'ticket_id' => 'INV-TEST-001',
            'assigned_to' => $user->id,
            'status' => 1,
            'created_at' => Carbon::now()->subDays(2)
        ]);

        Invoice::create([
            'ticket_id' => 'INV-TEST-002',
            'assigned_to' => $user->id,
            'status' => 1,
            'created_at' => Carbon::now()->subDays(5)
        ]);

        Invoice::create([
            'ticket_id' => 'INV-TEST-003',
            'assigned_to' => $user->id,
            'status' => 1,
            'created_at' => Carbon::now()->subDays(10)
        ]);

        echo "✓ Created 3 test invoices for user: {$user->email}\n";
    }
}
