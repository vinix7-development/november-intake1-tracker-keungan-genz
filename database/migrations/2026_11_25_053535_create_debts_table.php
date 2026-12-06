<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
public function up(): void
{
    Schema::create('debts', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->string('provider_name');
        $table->string('debt_name')->nullable();

        $table->unsignedBigInteger('principal');
        $table->decimal('interest_rate', 8, 2)->default(0);

        $table->unsignedInteger('tenor_months');
        $table->unsignedBigInteger('total_interest')->default(0);
        $table->unsignedBigInteger('total_amount');

        $table->date('start_date');
        $table->enum('status', ['active', 'paid', 'overdue'])
              ->default('active');

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('debts');
}

};
