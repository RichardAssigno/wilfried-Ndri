<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('awards', function (Blueprint $table) { $table->id(); $table->string('titre'); $table->string('evenement'); $table->unsignedSmallInteger('annee'); $table->text('description'); $table->string('image')->nullable(); $table->boolean('statut')->default(true); $table->timestamps(); $table->softDeletes(); }); }
    public function down(): void { Schema::dropIfExists('awards'); }
};
