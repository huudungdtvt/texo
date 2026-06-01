<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Support\Forms\SeoFields;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin dịch vụ')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tên dịch vụ')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('Để trống sẽ tự sinh.')
                            ->unique(ignoreRecord: true),
                        TextInput::make('icon')
                            ->label('Icon (tên heroicon)')
                            ->helperText('VD: heroicon-o-building-office'),
                        Textarea::make('excerpt')
                            ->label('Mô tả ngắn')
                            ->rows(2)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Nội dung chi tiết')
                            ->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->directory('services')
                            ->maxSize(2048),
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
