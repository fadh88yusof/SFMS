<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('investments');

        Schema::create('investments', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('investment_name');

            $table->string('investment_type');

            $table->decimal('purchase_amount', 12, 2);

            $table->decimal('current_value', 12, 2);

            $table->date('purchase_date');

            $table->enum('status', ['Active', 'Sold'])
                ->default('Active');

            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};