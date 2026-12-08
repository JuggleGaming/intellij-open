<?php

namespace JuggleGaming\Intellijopen\Services;

use App\Models\Server;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HandoffService
{
    private const CODE_LENGTH = 64;

    public function createLink(User $user, Server $server, string $path, bool $isFile): string
    {
        $code = Str::random(self::CODE_LENGTH);

        Cache::put($this->cacheKey($code), [
            'user_id' => $user->id,
            'server_uuid' => $server->uuid,
        ], now()->addSeconds(max(10, (int) config('intellij-open.code_ttl', 120))));

        $product = preg_replace('/[^a-z0-9-]/', '', strtolower((string) config('intellij-open.product', 'idea'))) ?: 'idea';

        $query = http_build_query([
            'panel' => rtrim((string) config('app.url'), '/'),
            'server' => $server->uuid,
            'path' => $this->normalizePath($path),
            'type' => $isFile ? 'file' : 'dir',
            'code' => $code,
        ], '', '&', PHP_QUERY_RFC3986);

        return "jetbrains://$product/pelican/open?$query";
    }

    public function consume(string $code): ?array
    {
        if (strlen($code) !== self::CODE_LENGTH || !ctype_alnum($code)) {
            return null;
        }

        $data = Cache::pull($this->cacheKey($code));

        return is_array($data) ? $data : null;
    }

    private function normalizePath(string $path): string
    {
        $parts = [];
        foreach (explode('/', str_replace('\\', '/', $path)) as $part) {
            if ($part === '' || $part === '.') {
                continue;
            }
            if ($part === '..') {
                array_pop($parts);

                continue;
            }
            $parts[] = $part;
        }

        return '/' . implode('/', $parts);
    }

    private function cacheKey(string $code): string
    {
        return 'intellij-open:handoff:' . hash('sha256', $code);
    }
}
