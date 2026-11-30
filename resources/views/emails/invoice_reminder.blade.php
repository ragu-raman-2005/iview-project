<!DOCTYPE html>
<html>
<head>
    <title>Invoice Reminder - HEPL I-View Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #7bbfe6;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
            color: #333;
        }
        .reminder-info {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background-color: #007bff;
            color: white;
            padding: 12px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #0056b3;
        }
        td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .aging-header {
            background-color: #ffc107;
            color: #000;
            font-weight: bold;
        }
        .total-row {
            background-color: #e9ecef;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        .ticket-count {
            font-size: 18px;
            font-weight: bold;
            color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Invoice Reminder - {{ $ticketsData['max_days_pending'] }} Days Pending Invoices</h2>
        </div>
 
        <div class="greeting">
            Dear {{ ucfirst($name) }},
        </div>
 
        <div class="reminder-info">
            @if($reminderDay == 1)
                <strong>First Reminder:</strong> Your tickets have been pending for {{ $ticketsData['max_days_pending'] }} days. Please take immediate action.
            @elseif($reminderDay == 2)
                <strong>Second Reminder:</strong> Your tickets have been pending for {{ $ticketsData['max_days_pending'] }} days. Please take immediate action.
            @elseif($reminderDay == 3)
                <strong>Third Reminder:</strong> Your tickets have been pending for {{ $ticketsData['max_days_pending'] }} days. Your supervisor has been notified.
            @elseif($reminderDay == 4)
                <strong>Fourth Reminder:</strong> Your tickets have been pending for {{ $ticketsData['max_days_pending'] }} days. Your supervisor has been notified.
            @elseif($reminderDay == 5)
                <strong>Fifth Reminder:</strong> Your tickets have been pending for {{ $ticketsData['max_days_pending'] }} days. Your supervisor has been notified.
            @else
                <strong>Reminder #{{ $reminderDay }}:</strong> Your tickets have been pending for {{ $ticketsData['max_days_pending'] }} days. Your supervisor has been notified.
            @endif
        </div>
 
        <p>You have <span class="ticket-count">{{ count($ticketsData['day_0_3']) + count($ticketsData['day_4_7']) + count($ticketsData['day_7_plus']) }}</span> pending invoice(s) assigned to you. Please take immediate action.</p>
 
        <h3 style="color: #333; margin-top: 30px;">Ageing Report - Pending Invoices</h3>
       
        <table>
            <thead>
                <tr>
                    <th class="aging-header">Ticket ID</th>
                    <th class="aging-header">User Name</th>
                    <th class="aging-header">0 to 3 days</th>
                    <th class="aging-header">4 to 7 days</th>
                    <th class="aging-header">More than 7 Days</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $maxRows = max(count($ticketsData['day_0_3']), count($ticketsData['day_4_7']), count($ticketsData['day_7_plus']));
                @endphp
 
                @for($i = 0; $i < $maxRows; $i++)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ ucfirst($name) }}</td>
                        <td>
                            @if(isset($ticketsData['day_0_3'][$i]))
                                {{ $ticketsData['day_0_3'][$i]['ticket_number'] }}
                            @endif
                        </td>
                        <td>
                            @if(isset($ticketsData['day_4_7'][$i]))
                                {{ $ticketsData['day_4_7'][$i]['ticket_number'] }}
                            @endif
                        </td>
                        <td>
                            @if(isset($ticketsData['day_7_plus'][$i]))
                                {{ $ticketsData['day_7_plus'][$i]['ticket_number'] }}
                            @endif
                        </td>
                    </tr>
                @endfor
 
                <tr class="total-row">
                    <td>Grand Total</td>
                    <td></td>
                    <td>{{ count($ticketsData['day_0_3']) }}</td>
                    <td>{{ count($ticketsData['day_4_7']) }}</td>
                    <td>{{ count($ticketsData['day_7_plus']) }}</td>
                </tr>
            </tbody>
        </table>
 
        <!-- @if($reminderDay >= 2)
            <div style="margin-top: 20px; padding: 10px; background-color: #f8d7da; border-left: 4px solid #dc3545; color: #721c24;">
                <strong>Note:</strong> Any reminder >= 2 should be marked to supervisor
                @if($reminderDay == 3)
                    and division head
                @endif
            </div>
        @endif -->
 
        <div class="footer">
            <p><strong>Note:</strong> This is an auto-generated email. Please do not reply to this email.</p>
            <p>If you have any queries or facing any difficulties, please contact the Admin.</p>
            <p style="margin-top: 10px; color: #999;">HEPL I-View Portal - Invoice Management System</p>
           
            <div style="margin-top: 20px; text-align: center;">
                <a href="{{ config('app.url') }}" style="display: inline-block; padding: 12px 30px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px;">View Portal & Approve</a>
            </div>
        </div>
    </div>
</body>
</html>