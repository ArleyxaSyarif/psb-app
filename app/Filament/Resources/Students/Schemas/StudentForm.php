<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_lengkap')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('nomor_hp'),
                TextInput::make('alamat_ktp'),
                TextInput::make('alamat_domisili'),
                TextInput::make('kecamatan'),
                TextInput::make('kabupaten'),
                TextInput::make('provinsi'),
                TextInput::make('kewarganegaraan')
                    ->required()
                    ->default('WNI'),
                TextInput::make('tempat_lahir'),
                DatePicker::make('tanggal_lahir'),
                Select::make('jenis_kelamin')
                    ->options(['L' => 'L', 'P' => 'P']),
                Select::make('status_pernikahan')
                    ->options(['belum_menikah' => 'Belum menikah', 'menikah' => 'Menikah', 'lainnya' => 'Lainnya']),
                TextInput::make('agama'),
                Select::make('status')
                    ->options(['pending' => 'Pending', 'diterima' => 'Diterima', 'revisi' => 'Revisi', 'ditolak' => 'Ditolak'])
                    ->default('pending')
                    ->required(),
            ]);
    }
}
