<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('menu_item');
            $table->integer('quantity');
            $table->decimal('unit_price', 8, 2)->default(0.00);
            $table->decimal('total_price', 8, 2)->default(0.00);
            $table->string('status')->default('Pending');
            $table->text('notes')->nullable();
            $table->string('notification_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
