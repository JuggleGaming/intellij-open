<?php

namespace JuggleGaming\Intellijopen\Http\Controllers;

use App\Exceptions\DisplayException;
use App\Facades\Activity;
use App\Models\Server;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use JuggleGaming\Intellijopen\Services\HandoffService;

class ExchangeController extends Controller
{
    public function __construct(private HandoffService $handoff) {}

    public function __invoke(Request $request): JsonResponse
    {
        $code = $request->input('code');
        if (!is_string($code)) {
            return $this->error('Missing code.', 422);
        }

        $data = $this->handoff->consume($code);
        if ($data === null) {
            return $this->error('This link has expired or was already used. Click the button in the panel again.', 410);
        }

        $user = User::find($data['user_id']);
        $server = Server::where('uuid', $data['server_uuid'])->first();
        if ($user === null || $server === null) {
            return $this->error('The user or server of this link no longer exists.', 410);
        }

        try {
            $token = $user->createToken($this->memo($request->input('device')), []);
        } catch (DisplayException $exception) {
            return $this->error($exception->getMessage(), 409);
        }

        Activity::event('user:api-key.create')
            ->actor($user)
            ->subject($token->accessToken)
            ->property('identifier', $token->accessToken->identifier)
            ->log();

        return new JsonResponse([
            'api_key' => $token->accessToken->identifier . $token->plainTextToken,
            'identifier' => $token->accessToken->identifier,
            'user' => [
                'username' => $user->username,
            ],
            'server' => [
                'uuid' => $server->uuid,
                'name' => $server->name,
            ],
        ]);
    }

    private function memo(mixed $device): string
    {
        $template = (string) config('intellij-open.key_memo', 'intellij-open {device}');

        $device = is_string($device) ? trim(preg_replace('/[\p{C}]+/u', ' ', $device) ?? '') : '';
        $memo = str_replace('{device}', mb_substr($device, 0, 100), $template);

        $memo = trim(preg_replace('/\s+/u', ' ', $memo) ?? '', " \t-–—:|,");

        return $memo !== '' ? $memo : 'intellij-open';
    }

    private function error(string $message, int $status): JsonResponse
    {
        return new JsonResponse(['error' => $message], $status);
    }
}
