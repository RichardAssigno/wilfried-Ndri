<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('modele_images', function (Blueprint $table) {
        $table->id(); $table->foreignId('modeles_id')->constrained('modeles')->cascadeOnDelete();
        $table->string('image'); $table->boolean('statut')->default(true); $table->timestamps(); $table->softDeletes();
    }); }
    public function down(): void { Schema::dropIfExists('modele_images'); }
};
