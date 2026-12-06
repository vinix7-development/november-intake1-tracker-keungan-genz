<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
public function up(): void
{
    Schema::create('debt_installments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('debt_id')
              ->constrained()
              ->cascadeOnDelete();

        $table->unsignedInteger('installment_number');
        $table->unsignedBigInteger('installment_amount');
        $table->unsignedBigInteger('paid_amount')->default(0);

        $table->date('due_date');
        $table->date('paid_at')->nullable();

        $table->enum('status', ['upcoming', 'paid', 'overdue'])
              ->default('upcoming');

        $table->timestamps();

        $table->unique(['debt_id', 'installment_number']);
    });
}

public function down(): void
{
    Schema::dropIfExists('debt_installments');
}

};
