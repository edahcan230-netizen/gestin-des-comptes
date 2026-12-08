<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appartenir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();
            $table->foreignId('compte_id')->constrained()->cascadeOnDelete();
            $table->boolean('titulaire_principal')->default(false);
            $table->unsignedBigInteger('compte_principal_unique')
                ->nullable()
                ->storedAs('CASE WHEN titulaire_principal = 1 THEN compte_id ELSE NULL END');
            $table->timestamps();

            $table->unique(['client_id', 'compte_id']);
            $table->unique('compte_principal_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appartenir');
    }
};
