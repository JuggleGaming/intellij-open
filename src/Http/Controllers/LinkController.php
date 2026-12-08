<?php

namespace JuggleGaming\Intellijopen\Http\Controllers;

use App\Enums\SubuserPermission;
use App\Models\Server;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use JuggleGaming\Intellijopen\Services\HandoffService;

class LinkController extends Controller
{
    public function __invoke(Request $request, HandoffService $handoff): JsonResponse
    {
        $data = $request->validate([
            'server' => ['required', 'string'],
            'path' => ['nullable', 'string', 'max:4096'],
        ]);

        $user = $request->user();
        $server = Server::where('uuid', $data['server'])->first();

        abort_unless($server !== null && $user?->can(SubuserPermission::FileRead, $server), 403);

        return new JsonResponse([
            'link' => $handoff->createLink($user, $server, $data['path'] ?? '/'),
        ]);
    }
}
