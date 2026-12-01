<?php

namespace App\Filament\Resources\Bukus\Tables;

use App\Models\Buku;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BukuTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')
                    ->label('Cover')
                    ->disk('public')
                    ->getStateUsing(fn (Buku $record): ?string => Buku::resolveFilamentColumnState($record->cover))
                    ->square(),
                TextColumn::make('judul')->label('Judul')->searchable()->wrap()->weight('bold'),
                TextColumn::make('penulis')->label('Penulis')->searchable(),
                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Buku::kategoriOptions()[Buku::normalizeKategori($state)] ?? 'Buku Referensi & Monograf')
                    ->color(fn (?string $state): string => Buku::normalizeKategori($state) === 'fiksi' ? 'warning' : 'info'),
                TextColumn::make('isbn')->label('ISBN')->copyable(),
                IconColumn::make('is_published')->label('Tayang')->boolean(),
            ])
            ->filters([
                SelectFilter::make('kategori')->label('Kategori')->options(Buku::kategoriOptions()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
