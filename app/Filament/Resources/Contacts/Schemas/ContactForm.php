<?php

namespace App\Filament\Resources\Contacts\Schemas;

use App\Models\Contact;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Nội dung liên hệ')
                    ->description('Thông tin do khách gửi từ form công khai (chỉ đọc).')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Họ tên')->disabled(),
                        TextInput::make('email')->label('Email')->disabled(),
                        TextInput::make('phone')->label('Điện thoại')->disabled(),
                        TextInput::make('subject')->label('Tiêu đề')->disabled(),
                        Textarea::make('message')->label('Nội dung')->disabled()->rows(5)->columnSpanFull(),
                    ]),
                Section::make('Xử lý')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->label('Trạng thái')
                            ->options(Contact::STATUSES)
                            ->default('new')
                            ->required(),
                        DateTimePicker::make('handled_at')->label('Thời điểm xử lý'),
                    ]),
            ]);
    }
}
