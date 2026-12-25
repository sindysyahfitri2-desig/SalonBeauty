<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('layanan')
                    ->required(),
                DatePicker::make('tanggal')
                    ->required(),
                TimePicker::make('jam')
                    ->required(),
                TextInput::make('nama')
                    ->required(),
                TextInput::make('no_telepon')
                    ->tel()
                    ->required(),
                TextInput::make('metode_pembayaran')
                    ->default(null),
                TextInput::make('status')
                    ->required()
                    ->default('Menunggu'),
            ]);
    }
}
