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
            $table->integer('user_id');
            $table->decimal('total',12,3);
            $table->integer('payment_method_id');
            $table->string('address');
            $table->string('status');
            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
