<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('modeles', function (Blueprint $table) {
        $table->id(); $table->foreignId('categories_id')->constrained('categories')->cascadeOnUpdate()->restrictOnDelete();
        $table->string('nom'); $table->string('slug')->unique(); $table->text('description');
        $table->decimal('prix', 12, 2)->nullable(); $table->string('image_principale');
        $table->string('delai_confection')->nullable(); $table->text('matieres')->nullable();
        $table->boolean('statut')->default(true); $table->timestamps(); $table->softDeletes();
    }); }
    public function down(): void { Schema::dropIfExists('modeles'); }
};
