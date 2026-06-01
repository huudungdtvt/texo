<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Chứng chỉ')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Tên chứng chỉ')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('issued_by')->label('Cơ quan cấp'),
                        DatePicker::make('issued_at')->label('Ngày cấp'),
                        Textarea::make('description')->label('Mô tả')->rows(2)->columnSpanFull(),
                        FileUpload::make('image')
                            ->label('Ảnh chứng chỉ')
                            ->image()
                            ->directory('certificates')
                            ->maxSize(3072),
                        FileUpload::make('file')
                            ->label('File PDF đính kèm')
                            ->acceptedFileTypes(['application/pdf'])
                            ->directory('certificates/files')
                            ->maxSize(10240),
                        Toggle::make('is_active')->label('Hiển thị')->default(true),
                        TextInput::make('sort_order')->label('Thứ tự')->numeric()->default(0),
                    ]),
            ]);
    }
}
