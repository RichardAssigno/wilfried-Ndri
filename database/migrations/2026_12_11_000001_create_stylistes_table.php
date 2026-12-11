<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stylistes', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);
            $table->string('fonction', 180)->nullable();
            $table->text('presentation')->nullable();
            $table->longText('histoire');
            $table->text('specialites')->nullable();
            $table->text('citation')->nullable();
            $table->string('localisation', 180)->nullable();
            $table->string('photo')->nullable();
            $table->text('instagram')->nullable();
            $table->text('site_web')->nullable();
            $table->unsignedInteger('ordre')->default(0);
            $table->boolean('statut')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['statut', 'ordre', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stylistes');
    }
};
