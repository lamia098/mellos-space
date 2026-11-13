<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

/**
 * عدّاد الزوار: كل متصفح جديد ينحسب مرة وحدة (كوكي لمدة سنة).
 * الرقم ينحفظ في نفس مكان التذاكر (stats/visitors.json) ويطلع في أسفل الموقع.
 */
class CountVisitors
{
    private const FILE = 'stats/visitors.json';
    private const COOKIE = 'mello_seen';
    private const BOTS = '/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|telegram|discord|curl|wget|python|headless/i';

    public function handle(Request $request, Closure $next)
    {
        $count = 0;
        try {
            $disk = Storage::disk(config('ticket.disk', 'public'));
            $count = (int) (json_decode((string) ($disk->exists(self::FILE) ? $disk->get(self::FILE) : ''), true)['count'] ?? 0);

            $isPage = $request->isMethod('GET') && ! $request->expectsJson()
                && ! $request->is('og-ticket.png', 'm/*', 'up');
            $isBot = preg_match(self::BOTS, (string) $request->userAgent()) === 1;

            if ($isPage && ! $isBot && ! $request->cookie(self::COOKIE)) {
                $count++;
                $disk->put(self::FILE, json_encode(['count' => $count, 'updated' => now()->toIso8601String()]));
                Cookie::queue(self::COOKIE, '1', 60 * 24 * 365);
            }
        } catch (\Throwable $e) {
            Log::info('Visitor counter skipped', ['error' => $e->getMessage()]);
        }

        View::share('visitors', $count);

        return $next($request);
    }
}
