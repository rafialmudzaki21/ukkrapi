<?php

namespace App\Filament\Resources\MatchRecords;

use App\Filament\Resources\MatchRecords\Pages\CreateMatchRecord;
use App\Filament\Resources\MatchRecords\Pages\EditMatchRecord;
use App\Filament\Resources\MatchRecords\Pages\ListMatchRecords;
use App\Filament\Resources\MatchRecords\Pages\ViewMatchRecord;
use App\Filament\Resources\MatchRecords\Schemas\MatchRecordForm;
use App\Filament\Resources\MatchRecords\Schemas\MatchRecordInfolist;
use App\Filament\Resources\MatchRecords\Tables\MatchRecordsTable;
use App\Models\MatchRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MatchRecordResource extends Resource
{
    protected static ?string $model = MatchRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return MatchRecordForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MatchRecordInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MatchRecordsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMatchRecords::route('/'),
            'create' => CreateMatchRecord::route('/create'),
            'view' => ViewMatchRecord::route('/{record}'),
            'edit' => EditMatchRecord::route('/{record}/edit'),
        ];
    }
}
