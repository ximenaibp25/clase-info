<?php

namespace App\Filament\Resources\Libros\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;

class LibroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('titulo')
                    ->required(),
                TextInput::make('autor')
                    ->required(),
                TextInput::make('isbn')
                    ->required(),
                TextInput::make('editorial')
                    ->required(),
                DatePicker::make('publicacion')
                    ->required(),
                FileUpload::make('portada')
                    ->required(),
                Select::make('categoria')
    ->options([
        'novela' => 'novela',
        'cuento' => 'cuento',
        'libro de texto' => 'libro de texto',
    ])
                    ->required(),
            ]);
    }
}
