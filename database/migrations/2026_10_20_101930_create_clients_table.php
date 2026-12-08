<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('numero', 30)->unique();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('lieu_naissance', 150);
            $table->date('date_naissance');
            $table->date('date_inscrit');
            $table->boolean('actif')->default(true);
            $table->date('date_desactivation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
