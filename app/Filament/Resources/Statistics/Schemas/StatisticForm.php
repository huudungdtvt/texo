<?php

namespace App\Filament\Resources\Statistics\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StatisticForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Số liệu thống kê')
                    ->columns(2)
                    ->schema([
                        TextInput::make('label')
                            ->label('Nhãn')
                            ->required()
                            ->helperText('VD: Dự án / Khách hàng')
                            ->maxLength(255),
                        TextInput::make('value')
                            ->label('Giá trị')
                            ->required()
                            ->helperText('VD: 500+ , 369+')
                            ->maxLength(50),
                        TextInput::make('icon')
                            ->label('Icon (tên heroicon)')
                            ->helperText('VD: heroicon-o-building-office'),
                        Toggle::make('is_active')->label('Hiển thị')->default(true),
                        TextInput::make('sort_order')->label('Thứ tự')->numeric()->default(0),
                    ]),
            ]);
    }
}
