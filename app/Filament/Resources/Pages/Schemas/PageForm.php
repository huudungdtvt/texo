<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Support\Forms\SeoFields;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Nội dung trang')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tiêu đề')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Slug (đường dẫn)')
                            ->helperText('Để trống sẽ tự sinh từ tiêu đề.')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('template')
                            ->label('Template hiển thị')
                            ->helperText('Tên section/template Blade. Bỏ trống = mặc định.'),
                        Textarea::make('excerpt')
                            ->label('Mô tả ngắn')
                            ->rows(2)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Nội dung')
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label('Hiển thị')
                            ->default(true),
                        TextInput::make('sort_order')
                            ->label('Thứ tự')
                            ->numeric()
                            ->default(0),
                    ]),
                SeoFields::section(),
            ]);
    }
}
