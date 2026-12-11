<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('header_media', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('path')->unique();
            $table->string('type', 10);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void { Schema::dropIfExists('header_media'); }
};
