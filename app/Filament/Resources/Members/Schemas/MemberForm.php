<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('player_name')
                    ->label('Nama Pemain')
                    ->required(),
                TextInput::make('jersey_number')
                    ->label('Nomor Jersey')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('position')
                    ->label('Posisi')
                    ->options([
                        'PG' => 'Point Guard',
                        'SG' => 'Shooting Guard',
                        'SF' => 'Small Forward',
                        'PF' => 'Power Forward',
                        'C' => 'Center',
                    ])
                    ->required(),
                DatePicker::make('joined_date')
                    ->label('Tanggal Bergabung')
                    ->required(),
            ]);
    }
}
