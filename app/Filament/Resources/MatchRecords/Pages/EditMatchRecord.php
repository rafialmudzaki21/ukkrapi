<?php

namespace App\Filament\Resources\MatchRecords\Pages;

use App\Filament\Resources\MatchRecords\MatchRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditMatchRecord extends EditRecord
{
    protected static string $resource = MatchRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
