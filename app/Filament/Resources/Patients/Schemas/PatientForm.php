<?php

namespace App\Filament\Resources\Patients\Schemas;

//use Dom\Text;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PatientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date_of_birth')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Select::make('owner_id')
                    ->relationship('owner', 'name')
                    ->searchable() //untuk mencari data owner dengan nama
                    ->createOptionForm([
                        TextInput::make('name'),
                        TextInput::make('email'),
                        TextInput::make('phone')
                            ->required(),
                    ])
                    ->preload() // untuk memuat data owner saat form dibuka
                    ->required(),
                TextInput::make('type')
                    ->required(),
            ]);
    }
}
