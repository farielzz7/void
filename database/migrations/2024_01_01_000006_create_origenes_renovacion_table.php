<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('origenes_renovacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique(); // 'manual', 'stripe_auto', 'openpay_auto', 'transferencia'
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('origenes_renovacion');
    }
};
