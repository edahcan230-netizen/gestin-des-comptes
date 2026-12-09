<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('operations', function (Blueprint $table) {
            $table->foreignId('pret_id')->nullable()->constrained('prets')->nullOnDelete();
        });

        DB::table('operations')
            ->where('type', 'pret')
            ->orderBy('id')
            ->chunkById(100, function ($operations) {
                foreach ($operations as $operation) {
                    $pretId = DB::table('prets')->insertGetId([
                        'compte_id' => $operation->compte_id,
                        'montant_initial' => $operation->montant,
                        'reste_a_rembourser' => $operation->montant,
                        'created_at' => $operation->created_at,
                        'updated_at' => $operation->updated_at,
                    ]);

                    DB::table('operations')
                        ->where('id', $operation->id)
                        ->update(['pret_id' => $pretId]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('operations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pret_id');
        });
    }
};
