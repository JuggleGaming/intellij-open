<?php

namespace JuggleGaming\Intellijopen;

use App\Contracts\Plugins\HasPluginSettings;
use App\Traits\EnvironmentWriterTrait;
use Filament\Contracts\Plugin;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Panel;
use JuggleGaming\Intellijopen\Filament\OpenButton;

class IntellijopenPlugin implements HasPluginSettings, Plugin
{
    use EnvironmentWriterTrait;

    public function getId(): string
    {
        return 'intellij-open';
    }

    public function register(Panel $panel): void
    {
        if ($panel->getId() === 'server') {
            OpenButton::register();
        }
    }

    public function boot(Panel $panel): void {}

    public function getSettingsForm(): array
    {
        return [
            TextInput::make('product')
                ->label(trans('intellij-open::settings.product'))
                ->helperText(trans('intellij-open::settings.product_help'))
                ->required()
                ->regex('/^[a-z0-9-]+$/')
                ->datalist(['idea', 'phpstorm', 'webstorm', 'pycharm', 'goland', 'clion', 'rider', 'rubymine', 'rustrover']),
            TextInput::make('code_ttl')
                ->label(trans('intellij-open::settings.code_ttl'))
                ->helperText(trans('intellij-open::settings.code_ttl_help'))
                ->required()
                ->integer()
                ->minValue(10)
                ->maxValue(3600)
                ->suffix('s'),
            TextInput::make('key_memo')
                ->label(trans('intellij-open::settings.key_memo'))
                ->helperText(trans('intellij-open::settings.key_memo_help'))
                ->required()
                ->maxLength(100),
        ];
    }

    public function getSettingsFormData(): array
    {
        return [
            'product' => config('intellij-open.product'),
            'code_ttl' => config('intellij-open.code_ttl'),
            'key_memo' => config('intellij-open.key_memo'),
        ];
    }

    public function saveSettings(array $data): void
    {
        $this->writeToEnvironment([
            'INTELLIJ_OPEN_PRODUCT' => $data['product'],
            'INTELLIJ_OPEN_CODE_TTL' => (int) $data['code_ttl'],
            'INTELLIJ_OPEN_KEY_MEMO' => $data['key_memo'],
        ]);

        Notification::make()
            ->title(trans('intellij-open::settings.saved'))
            ->success()
            ->send();
    }
}
