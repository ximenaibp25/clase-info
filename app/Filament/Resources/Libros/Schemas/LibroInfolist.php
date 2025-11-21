<?php

namespace App\Filament\Resources\Libros\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class LibroInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('titulo'),
                TextEntry::make('autor'),
                TextEntry::make('isbn'),
                TextEntry::make('editorial'),
                TextEntry::make('publicacion'),
                TextEntry::make('portada'),
                TextEntry::make('categoria'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
