<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('about_sections', function (Blueprint $table) { $table->id(); $table->string('titre'); $table->longText('contenu'); $table->string('image')->nullable(); $table->unsignedInteger('ordre')->default(0); $table->boolean('statut')->default(true); $table->timestamps(); $table->softDeletes(); }); }
    public function down(): void { Schema::dropIfExists('about_sections'); }
};
