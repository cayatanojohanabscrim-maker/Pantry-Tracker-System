<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('donors', function (Blueprint $table) {
        $table->id(); $table->string('name'); $table->string('contact_number')->nullable(); $table->string('email')->nullable();
        $table->text('address')->nullable(); $table->enum('type', ['individual', 'organization', 'anonymous'])->default('individual'); $table->timestamps();
        $table->index('name');
    }); }
    public function down(): void { Schema::dropIfExists('donors'); }
};
