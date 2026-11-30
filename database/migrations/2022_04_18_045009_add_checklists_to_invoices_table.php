<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChecklistsToInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->boolean('scanner_checklists_status')->nullable();
            $table->boolean('financesorter_checklists_status')->nullable();
            $table->boolean('financemanager_checklists_status')->nullable();
            $table->dropColumn('assigndata');
            $table->dropColumn('checkboxdata');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->json('comment_count');
            $table->json('view_count');
        });
    }
}
