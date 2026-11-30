<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLastInvoiceIdsToInvoiceReminderLogsTable extends Migration
{
    public function up()
    {
        Schema::table('invoice_reminder_logs', function (Blueprint $table) {
            $table->json('last_invoice_ids')->nullable()->after('last_sent_date');
        });
    }

    public function down()
    {
        Schema::table('invoice_reminder_logs', function (Blueprint $table) {
            $table->dropColumn('last_invoice_ids');
        });
    }
}
