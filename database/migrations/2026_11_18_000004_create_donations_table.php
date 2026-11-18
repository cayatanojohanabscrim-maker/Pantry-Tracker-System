<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('donations', function (Blueprint $table) {
        $table->id(); $table->foreignId('donor_id')->constrained()->restrictOnDelete(); $table->foreignId('item_id')->constrained()->restrictOnDelete();
        $table->unsignedInteger('quantity'); $table->date('date_received')->index(); $table->text('notes')->nullable(); $table->timestamps();
        $table->index('donor_id'); $table->index('item_id');
    }); }
    public function down(): void { Schema::dropIfExists('donations'); }
};
