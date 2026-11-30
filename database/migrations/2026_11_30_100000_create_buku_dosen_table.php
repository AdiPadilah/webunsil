<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku_dosen', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('buku_id')->constrained('bukus')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosens')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['buku_id', 'dosen_id']);
        });

        if (Schema::hasTable('bukus') && Schema::hasTable('dosens')) {
            $dosens = DB::table('dosens')->get(['id', 'slug', 'profile_route']);
            $routeToDosenIds = [];

            foreach ($dosens as $dosen) {
                $routeToDosenIds['dosen.'.$dosen->slug][] = (int) $dosen->id;
                if (! empty($dosen->profile_route)) {
                    $routeToDosenIds[$dosen->profile_route][] = (int) $dosen->id;
                }
            }

            $now = now();
            $rows = [];

            foreach (DB::table('bukus')->whereNotNull('penulis_route')->get(['id', 'penulis_route']) as $buku) {
                foreach (array_unique($routeToDosenIds[$buku->penulis_route] ?? []) as $dosenId) {
                    $rows[] = [
                        'buku_id' => (int) $buku->id,
                        'dosen_id' => $dosenId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if ($rows !== []) {
                DB::table('buku_dosen')->insertOrIgnore($rows);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('buku_dosen');
    }
};
