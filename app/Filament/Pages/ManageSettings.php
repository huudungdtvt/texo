<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use UnitEnum;

/**
 * Trang cấu hình chung toàn site (logo, liên hệ, mạng xã hội, SEO mặc định, theme).
 * Lưu dưới dạng key-value vào bảng settings (model App\Models\Setting).
 */
class ManageSettings extends Page
{
    protected string $view = 'filament.pages.manage-settings';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Hệ thống';

    protected static ?int $navigationSort = 99;

    protected static ?string $title = 'Cấu hình chung';

    protected static ?string $navigationLabel = 'Cấu hình chung';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    /**
     * Danh sách key cấu hình kèm group (dùng cho cả mount và save).
     *
     * @return array<string, string>
     */
    protected function settingKeys(): array
    {
        return [
            // general
            'site_name' => 'general',
            'site_tagline' => 'general',
            'logo' => 'general',
            'favicon' => 'general',
            'copyright' => 'general',
            // contact
            'company_name' => 'contact',
            'contact_address' => 'contact',
            'contact_phone' => 'contact',
            'contact_email' => 'contact',
            'working_hours' => 'contact',
            'map_embed' => 'contact',
            // social
            'facebook_url' => 'social',
            'youtube_url' => 'social',
            'linkedin_url' => 'social',
            'zalo_url' => 'social',
            // seo
            'seo_default_title' => 'seo',
            'seo_default_description' => 'seo',
            'seo_default_og_image' => 'seo',
            'seo_organization_name' => 'seo',
            'seo_organization_logo' => 'seo',
            'google_analytics_id' => 'seo',
            'seo_default_noindex' => 'seo',
            // theme
            'active_theme' => 'theme',
            'theme_primary_color' => 'theme',
            'theme_font' => 'theme',
        ];
    }

    public function mount(): void
    {
        $state = [];
        foreach (array_keys($this->settingKeys()) as $key) {
            $state[$key] = Setting::get($key);
        }
        $this->form->fill($state);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Cấu hình')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Chung')
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                TextInput::make('site_name')->label('Tên website')->maxLength(255),
                                TextInput::make('site_tagline')->label('Khẩu hiệu / Tagline'),
                                FileUpload::make('logo')->label('Logo')->image()->directory('settings'),
                                FileUpload::make('favicon')->label('Favicon')->image()->directory('settings'),
                                TextInput::make('copyright')->label('Dòng bản quyền (footer)')->columnSpanFull(),
                            ]),
                        Tab::make('Liên hệ')
                            ->icon('heroicon-o-phone')
                            ->schema([
                                TextInput::make('company_name')->label('Tên công ty'),
                                TextInput::make('contact_phone')->label('Điện thoại'),
                                TextInput::make('contact_email')->label('Email')->email(),
                                TextInput::make('working_hours')->label('Giờ làm việc'),
                                Textarea::make('contact_address')->label('Địa chỉ')->rows(2)->columnSpanFull(),
                                Textarea::make('map_embed')->label('Mã nhúng Google Map (iframe)')->rows(3)->columnSpanFull(),
                            ]),
                        Tab::make('Mạng xã hội')
                            ->icon('heroicon-o-share')
                            ->schema([
                                TextInput::make('facebook_url')->label('Facebook')->url(),
                                TextInput::make('youtube_url')->label('YouTube')->url(),
                                TextInput::make('linkedin_url')->label('LinkedIn')->url(),
                                TextInput::make('zalo_url')->label('Zalo')->url(),
                            ]),
                        Tab::make('SEO mặc định')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                TextInput::make('seo_default_title')
                                    ->label('Meta title mặc định')
                                    ->helperText('Dùng khi trang không khai báo SEO riêng.')
                                    ->columnSpanFull(),
                                Textarea::make('seo_default_description')->label('Meta description mặc định')->rows(2)->columnSpanFull(),
                                FileUpload::make('seo_default_og_image')->label('OG image mặc định')->image()->directory('settings/seo'),
                                TextInput::make('google_analytics_id')->label('Google Analytics ID')->placeholder('G-XXXXXXX'),
                                TextInput::make('seo_organization_name')->label('Tên tổ chức (schema.org)'),
                                FileUpload::make('seo_organization_logo')->label('Logo tổ chức (schema.org)')->image()->directory('settings/seo'),
                                Toggle::make('seo_default_noindex')->label('Chặn lập chỉ mục toàn site (noindex)')->columnSpanFull(),
                            ]),
                        Tab::make('Giao diện')
                            ->icon('heroicon-o-paint-brush')
                            ->schema([
                                Select::make('active_theme')
                                    ->label('Theme đang kích hoạt')
                                    ->options(fn () => $this->availableThemes())
                                    ->default('default')
                                    ->helperText('Thêm thư mục theme mới trong resources/views/themes/ rồi chọn ở đây.'),
                                ColorPicker::make('theme_primary_color')->label('Màu thương hiệu'),
                                TextInput::make('theme_font')->label('Font chữ')->placeholder('Inter, sans-serif'),
                            ]),
                    ]),
            ]);
    }

    /** Quét các thư mục theme có sẵn để admin chọn */
    protected function availableThemes(): array
    {
        $path = resource_path('views/themes');
        if (! is_dir($path)) {
            return ['default' => 'default'];
        }

        return collect(scandir($path))
            ->reject(fn ($d) => in_array($d, ['.', '..'], true))
            ->filter(fn ($d) => is_dir($path . DIRECTORY_SEPARATOR . $d))
            ->mapWithKeys(fn ($d) => [$d => ucfirst($d)])
            ->toArray() ?: ['default' => 'default'];
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Lưu cấu hình')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $map = $this->settingKeys();

        foreach ($state as $key => $value) {
            Setting::set($key, $value, $map[$key] ?? 'general');
        }

        Notification::make()
            ->title('Đã lưu cấu hình')
            ->success()
            ->send();
    }
}
