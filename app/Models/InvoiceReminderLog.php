<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceReminderLog extends Model
{
    protected $fillable = ['user_id', 'reminder_day', 'last_sent_date', 'last_invoice_ids'];
    
    protected $casts = [
        'last_sent_date' => 'date'
    ];
}
