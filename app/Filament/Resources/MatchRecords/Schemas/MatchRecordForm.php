<?php

namespace App\Filament\Resources\MatchRecords\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class MatchRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('created_by')
                    ->default(fn() => Auth::user()->id),
                DateTimePicker::make('match_date')
                    ->label('Tanggal Pertandingan')
                    ->required(),
                TextInput::make('opponent')
                    ->label('Lawan')
                    ->required(),
                TextInput::make('score_us')
                    ->label('Skor Kami')
                    ->numeric()
                    ->required(),
                TextInput::make('score_them')
                    ->label('Skor Lawan')
                    ->numeric()
                    ->required(),
                Select::make('result')
                    ->label('Hasil')
                    ->options([
                        'W' => 'Menang',
                        'L' => 'Kalah',
                        'D' => 'Seri',
                    ])
                    ->required(),
                Textarea::make('notes')
                    ->label('Catatan')
                    ->columnSpanFull(),
            ]);
    }
}
