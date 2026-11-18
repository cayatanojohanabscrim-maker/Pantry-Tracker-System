<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('items', function (Blueprint $table) {
        $table->id(); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        $table->string('name')->unique(); $table->text('description')->nullable(); $table->string('unit');
        $table->unsignedInteger('quantity')->default(0); $table->unsignedInteger('low_stock_threshold')->default(10);
        $table->timestamps(); $table->softDeletes(); $table->index('name');
    }); }
    public function down(): void { Schema::dropIfExists('items'); }
};
