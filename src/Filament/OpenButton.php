<?php

namespace JuggleGaming\Intellijopen\Filament;

use App\Enums\CustomizationKey;
use App\Enums\SubuserPermission;
use App\Enums\TablerIcon;
use App\Filament\Server\Resources\Files\Pages\ListFiles;
use App\Models\Server;
use Filament\Facades\Filament;
use Filament\Support\Facades\FilamentView;
use Filament\Tables\View\TablesRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Js;

class OpenButton
{
    public static function register(): void
    {
        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_GROUPING_SELECTOR_AFTER,
            fn () => self::render(),
            scopes: ListFiles::class,
        );
    }

    private static function render(): string
    {
        $server = Filament::getTenant();
        if (!$server instanceof Server || !user()?->can(SubuserPermission::FileRead, $server)) {
            return '';
        }

        $url = Js::from(route('intellij-open.link'));
        $uuid = Js::from($server->uuid);
        $error = Js::from(trans('intellij-open::actions.failed'));

        $alpine = <<<JS
            {
                async open() {
                    const response = await fetch($url, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        },
                        body: JSON.stringify({ server: $uuid, path: \$wire.path ?? '/' }),
                    });

                    if (!response.ok) {
                        new FilamentNotification().title($error).danger().send();

                        return;
                    }

                    window.location.href = (await response.json()).link;
                },
            }
            JS;

        return Blade::render(<<<'BLADE'
            @if ($iconButton)
                <x-filament::icon-button
                    color="primary"
                    :icon="$icon"
                    :icon-size="\Filament\Support\Enums\IconSize::ExtraLarge"
                    :label="$label"
                    :tooltip="$label"
                    :x-data="$alpine"
                    x-on:click="open()"
                />
            @else
                <x-filament::button
                    color="primary"
                    :icon="$icon"
                    :icon-size="\Filament\Support\Enums\IconSize::Large"
                    :label-sr-only="true"
                    :tooltip="$label"
                    :x-data="$alpine"
                    x-on:click="open()"
                >
                    {{ $label }}
                </x-filament::button>
            @endif
            BLADE, [
            'iconButton' => (bool) user()?->getCustomization(CustomizationKey::ButtonStyle),
            'icon' => TablerIcon::Code,
            'label' => trans('intellij-open::actions.open'),
            'alpine' => $alpine,
        ]);
    }
}
