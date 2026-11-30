<?php

namespace App\Filament\Resources\Bukus\Schemas;

use App\Models\Dosen;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BukuForm
{
    /**
     * Komponen identitas & sampul buku yang dipakai ulang oleh form Buku dan modal tambah buku di form Dosen.
     *
     * @return array<int, \Filament\Schemas\Components\Component>
     */
    public static function sharedFields(?string $defaultPenulis = null, bool $includeAuthorLinks = false): array
    {
        $fields = [
            TextInput::make('judul')
                ->label('Judul Buku')
                ->required()
                ->columnSpanFull(),
            TextInput::make('penulis')
                ->label('Nama Penulis')
                ->placeholder('Contoh 1 penulis: Andhy Romdani, S.T., M.Eng., Ph.D.')
                ->helperText('Jika lebih dari 1 penulis, pisahkan dengan koma tanpa gelar (gelar otomatis dihapus).')
                ->default($defaultPenulis)
                ->required(),
        ];

        if ($includeAuthorLinks) {
            $fields[] = Select::make('penulis_route')
                ->label('Tautan Profil Utama Dosen (Opsional)')
                ->options(Dosen::profileRouteOptions())
                ->placeholder('Tidak perlu ditautkan')
                ->nullable();
        }

        $fields = array_merge($fields, [
            Select::make('kategori')
                ->label('Kategori Buku')
                ->options([
                    'non-fiksi' => 'Buku Ajar / Non-Fiksi',
                    'fiksi' => 'Fiksi / Novel',
                ])
                ->default('non-fiksi')
                ->required(),
            TextInput::make('label')
                ->label('Label Badge')
                ->default('Non-Fiksi')
                ->placeholder('Buku Referensi / Book Chapter / Novel Fiksi'),
            TextInput::make('tahun')
                ->label('Tahun Terbit (Opsional)')
                ->numeric(),
            TextInput::make('isbn')
                ->label('Nomor ISBN (Opsional)')
                ->placeholder('Contoh: 978-623-xxxx-xx-x'),
        ]);

        if (! $includeAuthorLinks) {
            $fields[] = FileUpload::make('cover')
                ->label('Upload Gambar Cover Buku (Opsional)')
                ->image()
                ->disk('public')
                ->directory('buku-covers')
                ->helperText('Jika tidak diunggah, website menampilkan sampul bawaan biru Teknik Sipil.')
                ->columnSpanFull();
            $fields[] = Toggle::make('is_published')
                ->label('Tampilkan di Halaman Buku & Profil Dosen?')
                ->default(true)
                ->columnSpanFull();
        }

        return $fields;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Buku & Penulis')
                ->description('Data buku akan tampil pada katalog Buku Ajar & Referensi Dosen dan bisa dicari langsung.')
                ->schema([
                    ...static::sharedFields(includeAuthorLinks: true),
                    Select::make('dosens')
                        ->label('Tautkan ke Beberapa Profil Dosen / Co-Author (Opsional)')
                        ->relationship('dosens', 'nama')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->helperText('Pilih semua dosen penulis agar buku otomatis muncul di profil masing-masing.')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Cover Buku & Status Tayang')
                ->schema([
                    FileUpload::make('cover')
                        ->label('Upload Gambar Cover Buku (Opsional)')
                        ->image()
                        ->disk('public')
                        ->directory('buku-covers')
                        ->helperText('Jika tidak diunggah, website menampilkan sampul bawaan biru Teknik Sipil.'),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Buku?')
                        ->default(true),
                ]),
        ]);
    }
}
