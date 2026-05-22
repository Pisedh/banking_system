<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            //sender account
            $table->foreignId('sender_account_id')
            ->constrained('account')
            ->onDelete('cascade');

            //receiver account
            $table->foreignId('receiver_account_id')
            ->contrained('account')
            ->onDelete('cascade');


            $table->decimal('amount', 15, 2);

            //tranfer type
            $table->enum('type',[
                'deposit',
                'withdraw',
                'transfer'
            ])->default('transfer');

            $table->enum('status',[
                'pending',
                'sucess',
                'failed'
            ])->default('pending');

            $table->text('decription')->nullable();



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
