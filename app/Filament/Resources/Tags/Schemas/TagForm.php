<?php

namespace App\Filament\Resources\Tags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thẻ')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên thẻ')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('Để trống sẽ tự sinh.')
                            ->unique(ignoreRecord: true),
                    ]),
            ]);
    }
}
