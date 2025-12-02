<?php

namespace App\Filament\Resources\MatchRecords\Pages;

use App\Filament\Resources\MatchRecords\MatchRecordResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMatchRecord extends ViewRecord
{
    protected static string $resource = MatchRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
