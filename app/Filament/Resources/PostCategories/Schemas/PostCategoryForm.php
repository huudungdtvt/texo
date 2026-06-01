<?php

namespace App\Filament\Resources\PostCategories\Schemas;

use App\Filament\Support\Forms\SeoFields;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Danh mục')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên danh mục')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('Để trống sẽ tự sinh.')
                            ->unique(ignoreRecord: true),
                        Textarea::make('description')
                            ->label('Mô tả')
                            ->rows(2)
                            ->columnSpanFull(),
                        Toggle::make('is_active')->label('Hiển thị')->default(true),
                        TextInput::make('sort_order')->label('Thứ tự')->numeric()->default(0),
                    ]),
                SeoFields::section(),
            ]);
    }
}
