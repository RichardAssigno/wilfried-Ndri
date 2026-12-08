<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('commandes', function (Blueprint $table) {
        $table->id(); $table->foreignId('modeles_id')->nullable()->constrained('modeles')->nullOnDelete();
        $table->string('nom'); $table->string('prenoms'); $table->string('telephone', 30);
        $table->string('email')->nullable(); $table->string('categorie')->nullable(); $table->string('taille', 30);
        $table->unsignedInteger('quantite')->default(1); $table->string('couleur', 80); $table->text('message')->nullable();
        $table->boolean('urgence')->default(false); $table->string('statut')->default('nouvelle');
        $table->timestamps(); $table->softDeletes();
    }); }
    public function down(): void { Schema::dropIfExists('commandes'); }
};
