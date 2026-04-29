<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Table;


class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_lengkap')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('nomor_hp')
                    ->searchable(),
                // TextColumn::make('alamat_ktp')
                //     ->searchable(),
                // TextColumn::make('alamat_domisili')
                //     ->searchable(),
                // TextColumn::make('kecamatan')
                //     ->searchable(),
                // TextColumn::make('kabupaten')
                //     ->searchable(),
                // TextColumn::make('provinsi')
                //     ->searchable(),
                // TextColumn::make('kewarganegaraan')
                //     ->searchable(),
                // TextColumn::make('tempat_lahir')
                //     ->searchable(),
                // TextColumn::make('tanggal_lahir')
                //     ->date()
                //     ->sortable(),
                // TextColumn::make('jenis_kelamin')
                //     ->badge(),
                // TextColumn::make('status_pernikahan')
                //     ->badge(),
                // TextColumn::make('agama')
                //     ->searchable(),
                SelectColumn::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'diterima' => 'Diterima',
                        'ditolak' => 'Ditolak',
                    ]),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
