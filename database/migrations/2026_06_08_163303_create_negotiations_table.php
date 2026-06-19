<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('negotiations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')->constrained()->cascadeOnDelete();

            $table->foreignId('buyer_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('seller_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->decimal('offer_price', 12, 2);

            $table->text('message')->nullable();

            $table->enum('status', [
                'pending',
                'accepted',
                'rejected'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('negotiations');
    }
};