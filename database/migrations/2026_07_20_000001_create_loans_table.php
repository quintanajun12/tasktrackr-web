<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade'); // deleting a user removes their loans

            $table->decimal('loan_amount', 12, 2);
            $table->enum('loan_type', ['Tuition', 'Books', 'Living Expenses']);
            $table->enum('status', ['Pending', 'Approved', 'Disbursed'])->default('Pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
