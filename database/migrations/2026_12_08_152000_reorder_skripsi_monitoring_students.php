<?php

use App\Models\SkripsiMonitoring;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $this->applyOrder([
            '23701148' => 1,  // Riska
            '237011047' => 2, // Amelia Kamilatunnisa
            '237011032' => 3, // Hani Rusiani
            '237011031' => 4, // Gian Kasih Maheswari
        ]);
    }

    public function down(): void
    {
        $this->applyOrder([
            '237011047' => 1,
            '23701148' => 2,
            '237011031' => 3,
            '237011032' => 5,
        ]);
    }

    /**
     * @param  array<string, int>  $orderByNpm
     */
    private function applyOrder(array $orderByNpm): void
    {
        foreach ($orderByNpm as $npm => $urutan) {
            SkripsiMonitoring::query()
                ->where('npm', $npm)
                ->update(['urutan' => $urutan]);
        }
    }
};
