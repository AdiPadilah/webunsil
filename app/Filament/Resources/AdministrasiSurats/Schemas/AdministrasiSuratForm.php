<?php

namespace App\Filament\Resources\AdministrasiSurats\Schemas;

use App\Models\AdministrasiSurat;
use App\Models\SiteSetting;
use App\Models\SkripsiMonitoring;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AdministrasiSuratForm
{
    public static function configure(Schema $schema): Schema
    {
        $lecturerSuggestions = static fn (): array => array_values(SkripsiMonitoring::lecturerOptions());

        return $schema->components([
            Section::make('Jenis & Identitas Surat')
                ->description('Arsip surat terhubung dua arah dengan generator Surat Prodi & Undangan di /administrasi.')
                ->schema([
                    Select::make('jenis')
                        ->label('Jenis Surat')
                        ->options(AdministrasiSurat::jenisOptions())
                        ->default(AdministrasiSurat::JENIS_UMUM)
                        ->required()
                        ->live(),
                    TextInput::make('nomor_surat')
                        ->label('Nomor Surat')
                        ->placeholder('Contoh: B/123/UN58.09/EP.00.01/2026')
                        ->maxLength(255),
                    TextInput::make('lampiran')
                        ->label('Lampiran')
                        ->default('-')
                        ->maxLength(255),
                    DatePicker::make('tanggal_surat')
                        ->label('Tanggal Surat')
                        ->default(now()->toDateString()),
                ])
                ->columns(2),

            Section::make('Isi Surat Prodi Teknik Sipil (Umum)')
                ->visible(fn (callable $get): bool => ($get('jenis') ?? AdministrasiSurat::JENIS_UMUM) === AdministrasiSurat::JENIS_UMUM)
                ->schema([
                    TextInput::make('perihal')
                        ->label('Perihal / Hal')
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Textarea::make('kepada')
                        ->label('Kepada Yth. (Tujuan Surat)')
                        ->rows(3)
                        ->columnSpanFull(),
                    Textarea::make('isi_surat')
                        ->label('Isi / Narasi Surat')
                        ->rows(8)
                        ->columnSpanFull(),
                ]),

            Section::make('Data Undangan Seminar / Sidang')
                ->visible(fn (callable $get): bool => $get('jenis') === AdministrasiSurat::JENIS_UNDANGAN)
                ->schema([
                    Select::make('skripsi_monitoring_id')
                        ->label('Ambil dari Monitoring Skripsi')
                        ->options(static fn (): array => SkripsiMonitoring::query()
                            ->orderBy('nama_mahasiswa')
                            ->get()
                            ->mapWithKeys(static fn (SkripsiMonitoring $student): array => [
                                $student->id => "{$student->nama_mahasiswa} ({$student->npm})",
                            ])
                            ->all())
                        ->searchable()
                        ->nullable()
                        ->live()
                        ->afterStateUpdated(static function ($state, callable $set): void {
                            if (blank($state)) {
                                return;
                            }

                            $student = SkripsiMonitoring::find((int) $state);
                            if (! $student) {
                                return;
                            }

                            $set('nama_mahasiswa', $student->nama_mahasiswa);
                            $set('npm', $student->npm);
                            $set('angkatan', $student->angkatan);
                            $set('judul_skripsi', (string) ($student->judul_skripsi ?? ''));

                            $grouped = [];
                            $pairs = [
                                'Pembimbing 1' => $student->pembimbing_1,
                                'Pembimbing 2' => $student->pembimbing_2,
                                'Penguji 1' => $student->penguji_1,
                                'Penguji 2' => $student->penguji_2,
                            ];

                            foreach ($pairs as $role => $name) {
                                $cleanName = trim((string) $name);
                                if ($cleanName === '') {
                                    continue;
                                }

                                if (! isset($grouped[$cleanName])) {
                                    $grouped[$cleanName] = [
                                        'name' => $cleanName,
                                        'roles' => [],
                                    ];
                                }
                                $grouped[$cleanName]['roles'][] = $role;
                            }

                            if ($grouped !== []) {
                                $set('penerima_dosen', array_values($grouped));
                            }
                        })
                        ->columnSpanFull(),
                    Select::make('jenis_kegiatan')
                        ->label('Jenis Kegiatan')
                        ->options(AdministrasiSurat::KEGIATAN_OPTIONS)
                        ->default('Seminar Proposal'),
                    TextInput::make('nama_mahasiswa')
                        ->label('Nama Mahasiswa')
                        ->maxLength(255),
                    TextInput::make('npm')
                        ->label('NPM')
                        ->maxLength(50),
                    TextInput::make('angkatan')
                        ->label('Angkatan')
                        ->maxLength(20),
                    DatePicker::make('tanggal_kegiatan')
                        ->label('Tanggal Kegiatan'),
                    TextInput::make('waktu_kegiatan')
                        ->label('Waktu Kegiatan')
                        ->placeholder('Contoh: 09.00 - 11.00 WIB')
                        ->maxLength(120),
                    TextInput::make('tempat_kegiatan')
                        ->label('Tempat / Ruangan')
                        ->placeholder('Contoh: Ruang Sidang FT UNSIL')
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Textarea::make('judul_skripsi')
                        ->label('Judul Skripsi')
                        ->rows(2)
                        ->columnSpanFull(),
                    Repeater::make('penerima_dosen')
                        ->label('Daftar Dosen Penerima Undangan')
                        ->schema([
                            TextInput::make('name')
                                ->label('Nama Dosen')
                                ->datalist($lecturerSuggestions)
                                ->required(),
                            Select::make('roles')
                                ->label('Peran')
                                ->multiple()
                                ->options([
                                    'Pembimbing 1' => 'Pembimbing 1',
                                    'Pembimbing 2' => 'Pembimbing 2',
                                    'Penguji 1' => 'Penguji 1',
                                    'Penguji 2' => 'Penguji 2',
                                ]),
                        ])
                        ->columns(2)
                        ->defaultItems(0)
                        ->addActionLabel('Tambah Dosen Penerima')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Kop & Penandatangan')
                ->schema([
                    TextInput::make('kota_terbit')
                        ->label('Kota Terbit')
                        ->default('Tasikmalaya')
                        ->required()
                        ->maxLength(120),
                    TextInput::make('alamat_kop')
                        ->label('Alamat Tambahan Kop (Opsional)')
                        ->maxLength(500),
                    TextInput::make('penandatangan_jabatan')
                        ->label('Jabatan Penandatangan')
                        ->default(static fn (): string => SiteSetting::current()->resolvedText('kaprodi_jabatan'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('penandatangan_nama')
                        ->label('Nama Penandatangan')
                        ->default(static fn (): string => SiteSetting::current()->resolvedAdministrasiSignerName())
                        ->required()
                        ->maxLength(255),
                    TextInput::make('penandatangan_nip')
                        ->label('NIP / NIDN Penandatangan')
                        ->maxLength(100),
                    Textarea::make('catatan')
                        ->label('Catatan Internal')
                        ->rows(2)
                        ->columnSpanFull(),
                ])
                ->columns(2),
        ]);
    }
}
