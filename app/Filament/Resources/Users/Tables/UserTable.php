<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class UserTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Pengguna')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->icon('heroicon-o-envelope')
                    ->searchable(),

                TextColumn::make('npm')
                    ->label('NPM')
                    ->placeholder('-')
                    ->searchable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('role')
                    ->label('Role Akses')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        User::ROLE_SUPER_ADMIN => 'Super Admin',
                        User::ROLE_ADMIN => 'Admin Prodi',
                        User::ROLE_MAHASISWA => 'Mahasiswa',
                        default => ucfirst((string) $state),
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        User::ROLE_SUPER_ADMIN => 'danger',
                        User::ROLE_ADMIN => 'info',
                        User::ROLE_MAHASISWA => 'success',
                        default => 'gray',
                    }),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->alignCenter(),

                TextColumn::make('is_verified')
                    ->label('Verifikasi')
                    ->badge()
                    ->formatStateUsing(fn ($state, User $record): string => match (true) {
                        $record->isAdmin() => 'Admin',
                        $state === true || $state === 1 => 'Terverifikasi',
                        $state === false || $state === 0 => 'Ditolak',
                        default => 'Menunggu',
                    })
                    ->color(fn ($state, User $record): string => match (true) {
                        $record->isAdmin() => 'gray',
                        $state === true || $state === 1 => 'success',
                        $state === false || $state === 0 => 'danger',
                        default => 'warning',
                    })
                    ->alignCenter(),

                TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Filter Role')
                    ->options([
                        User::ROLE_SUPER_ADMIN => 'Super Admin',
                        User::ROLE_ADMIN => 'Admin Prodi',
                        User::ROLE_MAHASISWA => 'Mahasiswa',
                    ]),

                TernaryFilter::make('is_verified')
                    ->label('Status Verifikasi')
                    ->placeholder('Semua')
                    ->trueLabel('Terverifikasi')
                    ->falseLabel('Belum Diverifikasi (Pending)')
                    ->queries(
                        true: fn ($query) => $query->where('is_verified', true),
                        false: fn ($query) => $query->whereNull('is_verified'),
                    ),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                // Tombol Verifikasi cepat langsung di baris
                Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('success')
                    ->visible(fn (User $record): bool => $record->isMahasiswa() && $record->isPendingVerification())
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi Akun Mahasiswa?')
                    ->modalDescription(fn (User $record): string => "Akun \"{$record->name}\" (NPM: {$record->npm}) akan diaktifkan dan dapat login ke Layanan Terpadu.")
                    ->action(fn (User $record) => $record->update(['is_verified' => true]))
                    ->successNotificationTitle('Akun berhasil diverifikasi.'),

                Action::make('reject')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (User $record): bool => $record->isMahasiswa() && $record->isPendingVerification())
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Pendaftaran?')
                    ->modalDescription(fn (User $record): string => "Akun \"{$record->name}\" (NPM: {$record->npm}) akan ditandai ditolak dan tidak bisa login.")
                    ->action(fn (User $record) => $record->update(['is_verified' => false]))
                    ->successNotificationTitle('Akun ditolak.'),

                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (User $record): bool => $record->id === auth()->id()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('bulk_verify')
                        ->label('Verifikasi Terpilih')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records
                            ->filter(fn (User $r) => $r->isMahasiswa())
                            ->each(fn (User $r) => $r->update(['is_verified' => true])))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
