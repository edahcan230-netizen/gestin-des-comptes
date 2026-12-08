<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comptes', function (Blueprint $table) {
            $table->id();
            $table->string('numero_compte', 30)->unique();
            $table->string('agence_code', 20);
            $table->string('type', 20);
            $table->date('date_creation');
            $table->boolean('actif')->default(true);
            $table->date('date_cloture')->nullable();
            $table->decimal('solde', 15, 2)->default(0);
            $table->boolean('autorise_pret')->nullable();
            $table->decimal('taux', 5, 2)->nullable();
            $table->timestamps();

            $table->foreign('agence_code')->references('code')->on('agences')->restrictOnDelete();
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comptes');
    }
};
