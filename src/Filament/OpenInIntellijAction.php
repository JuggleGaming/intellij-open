<?php

namespace JuggleGaming\Intellijopen\Filament;

use App\Enums\SubuserPermission;
use App\Enums\TablerIcon;
use App\Models\Server;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use JuggleGaming\Intellijopen\Services\HandoffService;
use Livewire\Component;

class OpenInIntellijAction
{
    public const FOLDER = 'intellij_open_folder';

    public static function forFolder(): Action
    {
        return self::make(self::FOLDER);
    }

    private static function make(string $name): Action
    {
        return Action::make($name)
            ->icon(TablerIcon::Code)
            ->color('gray')
            ->authorize(function () {
                $server = Filament::getTenant();

                return $server instanceof Server && user()?->can(SubuserPermission::FileRead, $server);
            })
            ->action(function (Component $livewire, HandoffService $handoff) {
                $server = Filament::getTenant();
                abort_unless($server instanceof Server, 403);

                $link = $handoff->createLink(user(), $server, (string) ($livewire->path ?? '/'));

                $livewire->js('window.location.href = ' . json_encode($link, JSON_UNESCAPED_SLASHES) . ';');
            });
    }
}
