<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Filament\Support\Forms\SeoFields;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Thông tin dự án')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên dự án')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('Để trống sẽ tự sinh.')
                            ->unique(ignoreRecord: true),
                        TextInput::make('year')
                            ->label('Năm thực hiện')
                            ->helperText('VD: 2019 hoặc 2018-2020')
                            ->maxLength(9),
                        TextInput::make('location')
                            ->label('Địa điểm'),
                        TextInput::make('investor')
                            ->label('Chủ đầu tư'),
                        TextInput::make('scope')
                            ->label('Hạng mục / phạm vi')
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Mô tả ngắn')
                            ->rows(2)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Nội dung chi tiết')
                            ->columnSpanFull(),
                    ]),
                Section::make('Hình ảnh')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->directory('projects')
                            ->maxSize(3072),
                        FileUpload::make('gallery')
                            ->label('Thư viện ảnh')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->directory('projects/gallery')
                            ->maxSize(3072)
                            ->columnSpanFull(),
                    ]),
                Section::make('Tuỳ chọn hiển thị')
                    ->columns(3)
                    ->schema([
                        Toggle::make('is_featured')
                            ->label('Dự án tiêu biểu (trang chủ)'),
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
