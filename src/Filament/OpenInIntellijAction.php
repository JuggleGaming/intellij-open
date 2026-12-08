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

    public const FILE = 'intellij_open_file';

    public static function forFolder(): Action
    {
        return self::make(self::FOLDER, false);
    }

    public static function forFile(): Action
    {
        return self::make(self::FILE, true);
    }

    private static function make(string $name, bool $isFile): Action
    {
        return Action::make($name)
            ->label(fn () => trans('intellij-open::actions.open'))
            ->icon(TablerIcon::Code)
            ->color('gray')
            ->authorize(function () {
                $server = Filament::getTenant();

                return $server instanceof Server && user()?->can(SubuserPermission::FileRead, $server);
            })
            ->action(function (Component $livewire, HandoffService $handoff) use ($isFile) {
                $server = Filament::getTenant();
                abort_unless($server instanceof Server, 403);

                $link = $handoff->createLink(user(), $server, (string) ($livewire->path ?? '/'), $isFile);

                $livewire->js('window.location.href = ' . json_encode($link, JSON_UNESCAPED_SLASHES) . ';');
            });
    }
}
