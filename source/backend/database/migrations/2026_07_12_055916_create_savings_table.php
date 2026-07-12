<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('saving_name');

            $table->decimal('target_amount',12,2);

            $table->decimal('current_amount',12,2)->default(0);

            $table->date('target_date');

            $table->enum('status',['Active','Completed'])
                ->default('Active');

            $table->text('notes')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings');
    }
};