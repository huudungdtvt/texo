<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Đánh giá khách hàng')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Họ tên')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('company')->label('Công ty'),
                        TextInput::make('position')->label('Chức vụ'),
                        Select::make('rating')
                            ->label('Đánh giá (sao)')
                            ->options([1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'])
                            ->default(5),
                        Textarea::make('content')
                            ->label('Nội dung đánh giá')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        FileUpload::make('avatar')
                            ->label('Ảnh đại diện')
                            ->image()
                            ->avatar()
                            ->directory('testimonials'),
                        Toggle::make('is_active')->label('Hiển thị')->default(true),
                        TextInput::make('sort_order')->label('Thứ tự')->numeric()->default(0),
                    ]),
            ]);
    }
}
