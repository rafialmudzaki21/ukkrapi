<?php

namespace App\Filament\Resources\MatchRecords\Pages;

use App\Filament\Resources\MatchRecords\MatchRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMatchRecords extends ListRecords
{
    protected static string $resource = MatchRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
