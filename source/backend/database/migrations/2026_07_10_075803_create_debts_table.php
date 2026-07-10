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
        Schema::create('debts', function (Blueprint $table) {

    $table->id();

    $table->foreignId('user_id')->constrained()->cascadeOnDelete();

    $table->string('debt_name');

    $table->string('debt_type');

    $table->decimal('total_amount', 12, 2);

    $table->decimal('monthly_payment', 12, 2);

    $table->decimal('remaining_balance', 12, 2);

    $table->date('start_date');

    $table->date('due_date');

    $table->string('status')->default('Active');

    $table->text('notes')->nullable();

    $table->timestamps();

});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};
