<?php

namespace App\Filament\Resources\Menus\Schemas;

use App\Models\Menu;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Mục menu')
                    ->columns(2)
                    ->schema([
                        TextInput::make('label')
                            ->label('Nhãn hiển thị')
                            ->required()
                            ->maxLength(255),
                        Select::make('location')
                            ->label('Vị trí')
                            ->options([
                                'header' => 'Menu trên (header)',
                                'footer' => 'Menu chân trang (footer)',
                            ])
                            ->default('header')
                            ->required(),
                        Select::make('parent_id')
                            ->label('Menu cha')
                            ->helperText('Để trống nếu là mục gốc.')
                            ->options(fn ($record) => Menu::query()
                                ->when($record, fn ($q) => $q->whereKeyNot($record->getKey()))
                                ->get()
                                ->pluck('label', 'id'))
                            ->searchable(),
                        Select::make('type')
                            ->label('Loại liên kết')
                            ->options([
                                'custom' => 'URL tuỳ ý',
                                'route' => 'Route có tên',
                                'page' => 'Trang CMS',
                            ])
                            ->default('custom')
                            ->live()
                            ->required(),
                        TextInput::make('url')
                            ->label('URL')
                            ->helperText('VD: https://... hoặc /lien-he')
                            ->visible(fn (Get $get) => $get('type') === 'custom'),
                        TextInput::make('route_name')
                            ->label('Tên route')
                            ->helperText('VD: services.index')
                            ->visible(fn (Get $get) => $get('type') === 'route'),
                        Select::make('page_id')
                            ->label('Trang CMS')
                            ->relationship('page', 'slug')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->title)
                            ->searchable()
                            ->preload()
                            ->visible(fn (Get $get) => $get('type') === 'page'),
                        Select::make('target')
                            ->label('Mở liên kết')
                            ->options([
                                '_self' => 'Cùng tab',
                                '_blank' => 'Tab mới',
                            ])
                            ->default('_self'),
                        TextInput::make('icon')->label('Icon (tuỳ chọn)'),
                        Toggle::make('is_active')->label('Hiển thị')->default(true),
                        TextInput::make('sort_order')->label('Thứ tự')->numeric()->default(0),
                    ]),
            ]);
    }
}
