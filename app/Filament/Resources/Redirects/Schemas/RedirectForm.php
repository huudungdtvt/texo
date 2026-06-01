<?php

namespace App\Filament\Resources\Redirects\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RedirectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Quy tắc chuyển hướng')
                    ->columns(2)
                    ->schema([
                        TextInput::make('from_path')
                            ->label('Đường dẫn nguồn')
                            ->required()
                            ->helperText('VD: /dich-vu-cu')
                            ->unique(ignoreRecord: true),
                        TextInput::make('to_path')
                            ->label('Chuyển đến')
                            ->required()
                            ->helperText('VD: /services hoặc URL đầy đủ'),
                        Select::make('status_code')
                            ->label('Mã trạng thái')
                            ->options([
                                301 => '301 - Vĩnh viễn',
                                302 => '302 - Tạm thời',
                            ])
                            ->default(301)
                            ->required(),
                        Toggle::make('is_active')->label('Kích hoạt')->default(true),
                    ]),
            ]);
    }
}
