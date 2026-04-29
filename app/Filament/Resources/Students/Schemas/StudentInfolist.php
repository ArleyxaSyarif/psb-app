<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StudentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_lengkap'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('nomor_hp')
                    ->placeholder('-'),
                TextEntry::make('alamat_ktp')
                    ->placeholder('-'),
                TextEntry::make('alamat_domisili')
                    ->placeholder('-'),
                TextEntry::make('kecamatan')
                    ->placeholder('-'),
                TextEntry::make('kabupaten')
                    ->placeholder('-'),
                TextEntry::make('provinsi')
                    ->placeholder('-'),
                TextEntry::make('kewarganegaraan'),
                TextEntry::make('tempat_lahir')
                    ->placeholder('-'),
                TextEntry::make('tanggal_lahir')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('jenis_kelamin')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('status_pernikahan')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('agama')
                    ->placeholder('-'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
