<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Agenda::defaultCatalog() as $row) {
            Agenda::firstOrCreate(
                ['judul' => $row['judul']],
                $row
            );
        }
    }
}
