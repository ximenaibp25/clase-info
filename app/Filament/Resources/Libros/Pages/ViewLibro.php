<?php

namespace App\Filament\Resources\Libros\Pages;

use App\Filament\Resources\Libros\LibroResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewLibro extends ViewRecord
{
    protected static string $resource = LibroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
