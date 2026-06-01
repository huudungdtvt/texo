<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\Forms\SeoFields;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Nội dung bài viết')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Tiêu đề')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('Để trống sẽ tự sinh.')
                            ->unique(ignoreRecord: true),
                        Select::make('post_category_id')
                            ->label('Danh mục')
                            ->relationship('category', 'slug')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                            ->searchable()
                            ->preload(),
                        Textarea::make('excerpt')
                            ->label('Mô tả ngắn')
                            ->rows(2)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Nội dung')
                            ->columnSpanFull(),
                    ]),
                Section::make('Phân loại & xuất bản')
                    ->columns(2)
                    ->schema([
                        Select::make('tags')
                            ->label('Thẻ (tags)')
                            ->relationship('tags', 'slug')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                            ->multiple()
                            ->searchable()
                            ->preload(),
                        FileUpload::make('featured_image')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->directory('posts')
                            ->maxSize(3072),
                        DateTimePicker::make('published_at')
                            ->label('Ngày đăng')
                            ->default(now()),
                        Toggle::make('is_active')
                            ->label('Hiển thị')
                            ->default(true),
                        Hidden::make('author_id')
                            ->default(fn () => Auth::id()),
                    ]),
                SeoFields::section(),
            ]);
    }
}
