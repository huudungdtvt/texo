<?php

namespace App\Filament\Support\Forms;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;

/**
 * Nhóm trường SEO dùng chung cho các entity có quan hệ morphOne "seo".
 * Gắn vào form bằng cách thêm SeoFields::section() vào schema.
 *
 * Các trường văn bản (meta_title, meta_description...) là translatable nên
 * sẽ hiển thị theo locale đang chọn ở LocaleSwitcher.
 */
class SeoFields
{
    public static function section(): Section
    {
        return Section::make('SEO & Chia sẻ mạng xã hội')
            ->description('Tối ưu hiển thị trên Google và mạng xã hội. Bỏ trống để dùng giá trị mặc định toàn site.')
            ->icon('heroicon-o-magnifying-glass')
            ->relationship('seo') // entangle với quan hệ morphOne SeoMeta
            ->collapsible()
            ->collapsed()
            ->columns(2)
            ->schema([
                TextInput::make('meta_title')
                    ->label('Meta title')
                    ->maxLength(255)
                    ->columnSpanFull(),
                Textarea::make('meta_description')
                    ->label('Meta description')
                    ->rows(2)
                    ->maxLength(500)
                    ->columnSpanFull(),
                TextInput::make('meta_keywords')
                    ->label('Meta keywords')
                    ->helperText('Phân tách bằng dấu phẩy.')
                    ->columnSpanFull(),
                TextInput::make('canonical_url')
                    ->label('Canonical URL')
                    ->url()
                    ->columnSpanFull(),
                TextInput::make('og_title')
                    ->label('OG title'),
                Select::make('og_type')
                    ->label('OG type')
                    ->options([
                        'website' => 'website',
                        'article' => 'article',
                        'profile' => 'profile',
                    ])
                    ->default('website'),
                Textarea::make('og_description')
                    ->label('OG description')
                    ->rows(2)
                    ->columnSpanFull(),
                FileUpload::make('og_image')
                    ->label('OG image (1200×630)')
                    ->image()
                    ->directory('seo')
                    ->maxSize(2048)
                    ->columnSpanFull(),
                Select::make('twitter_card')
                    ->label('Twitter card')
                    ->options([
                        'summary' => 'summary',
                        'summary_large_image' => 'summary_large_image',
                    ])
                    ->default('summary_large_image'),
                Toggle::make('robots_noindex')
                    ->label('noindex (ẩn khỏi kết quả tìm kiếm)'),
                Toggle::make('robots_nofollow')
                    ->label('nofollow'),
            ]);
    }
}
