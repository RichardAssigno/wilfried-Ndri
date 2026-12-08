<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('contacts', function (Blueprint $table) {
        $table->id(); $table->string('nom'); $table->string('email'); $table->string('telephone', 30)->nullable();
        $table->string('sujet'); $table->text('message'); $table->string('statut')->default('non_lu');
        $table->timestamps(); $table->softDeletes();
    }); }
    public function down(): void { Schema::dropIfExists('contacts'); }
};
