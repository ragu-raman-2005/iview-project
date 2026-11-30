<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_id')->nullable();
            $table->integer('uploaded_by')->nullable();
            $table->integer('assigned_to')->nullable();
            $table->string('document_name')->nullable();
            $table->string('document_orginal_name')->nullable();
            $table->string('document_ext')->nullable();
            $table->string('document_path')->nullable();
            $table->string('document_url')->nullable();
            $table->string('invoice_no')->nullable();
            $table->string('remarks')->nullable();
            $table->string('password')->nullable();
            $table->date('uploaded_at')->nullable();
            $table->boolean('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoices');
    }
}
