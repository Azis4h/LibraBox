<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['sale', 'rent', 'trade_in']);
            $table->enum('status', ['pending', 'paid', 'active', 'completed', 'overdue', 'cancelled', 'trade_in_pending', 'trade_in_approved', 'trade_in_rejected'])->default('pending');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->timestamp('transaction_date')->useCurrent();
            $table->timestamp('due_date')->nullable();
            $table->timestamp('return_date')->nullable();
            $table->decimal('fine_amount', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
