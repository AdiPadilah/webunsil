<?php

namespace Database\Seeders;

use App\Models\KemahasiswaanItem;
use Illuminate\Database\Seeder;

class KemahasiswaanItemSeeder extends Seeder
{
    public function run(): void
    {
        foreach (KemahasiswaanItem::defaultCatalog() as $row) {
            KemahasiswaanItem::firstOrCreate(
                [
                    'bagian' => $row['bagian'],
                    'judul' => $row['judul'],
                ],
                $row
            );
        }
    }
}
