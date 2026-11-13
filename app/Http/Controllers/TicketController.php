<?php

namespace App\Http\Controllers;

use App\Support\GifMaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    private const FIELDS = ['action', 'world', 'colors', 'style', 'extra', 'game', 'place'];

    /** الصفحة الرئيسية: الاسم + أسئلة البرومبت */
    public function index(Request $request)
    {
        $lang = $this->locale($request);

        return view('ticket.index', [
            'lang' => $lang,
            't'    => config("ticket.text.$lang"),
        ]);
    }

    /** POST /ticket — يولّد صورة البطاقة من البرومبت ويحفظها */
    public function generate(Request $request)
    {
        $lang = $this->locale($request);
        $t    = config("ticket.text.$lang");
        $max  = (int) config('ticket.name_max', 32);

        $name = $this->clean((string) $request->input('name', ''));
        if ($name === '' || mb_strlen($name) > $max) {
            return $this->fail($request, $name === '' ? $t['err_required'] : $t['err_max']);
        }

        $answers = [];
        foreach (self::FIELDS as $f) {
            $answers[$f] = mb_substr($this->clean((string) $request->input($f, '')), 0, 140);
        }

        $crew = $request->input('crew') === 'loki' ? 'loki' : 'lelo';

        $display = $this->displayPrompt($answers, $lang, $crew);
        $id      = Str::lower(Str::random(10));
        $disk    = Storage::disk(config('ticket.disk', 'public'));
        $note    = null;

        $path = null;
        if (filled(config('ticket.ai.key')) && trim(implode('', $answers)) !== '') {
            @set_time_limit(300);
            try {
                try {
                    $sheet = $this->callOpenAI($this->apiPrompt($answers, $crew), $crew);
                } catch (\Throwable $e) {
                    // لو المقاس العرضي ما انقبل، نرجع للشبكة المربعة 2×2
                    Log::info('Wide sheet failed, retrying square', ['error' => $e->getMessage()]);
                    config(['ticket.ai.size' => '1024x1024']);
                    $sheet = $this->callOpenAI(str_replace(
                        ['a grid of 3 columns x 2 rows = SIX keyframes', 'The six cells', '6-frame'],
                        ['a 2x2 grid of FOUR keyframes', 'The four cells', '4-frame'],
                        $this->apiPrompt($answers, $crew)), $crew);
                }
            } catch (\Throwable $e) {
                Log::warning('Ticket image generation failed', ['error' => $e->getMessage()]);

                return $this->fail($request, $t['gen_error'], 502);
            }
            // نحوّل اللقطات الأربع لـ GIF حقيقي، ولو ما زبط نحفظ الصورة ونحرّكها بالـCSS
            $gif  = GifMaker::fromSheet($sheet);
            $path = $gif ? "tickets/$id.gif" : "tickets/$id-sheet.png";
            $disk->put($path, $gif ?: $sheet, 'public');
        } elseif (! filled(config('ticket.ai.key'))) {
            $note = 'off';
        }

        $disk->put("tickets/$id.json", json_encode([
            'name'    => $name,
            'answers' => $answers,
            'crew'    => $crew,
            'prompt'  => $display,
            'image'   => $path,
            'lang'    => $lang,
            'at'      => now()->toIso8601String(),
        ], JSON_UNESCAPED_UNICODE));

        $url = route('ticket.saved', ['id' => $id]) . ($note ? '?note=off' : '');

        return $request->expectsJson()
            ? response()->json(['url' => $url])
            : redirect($url);
    }

    /** POST /gif — يحفظ الـGIF اللي سوّاه الطالب من مقطعه */
    public function upload(Request $request)
    {
        $lang = $this->locale($request);
        $t    = config("ticket.text.$lang");
        $name = $this->clean((string) $request->input('name', ''));
        if ($name === '' || mb_strlen($name) > (int) config('ticket.name_max', 32)) {
            return response()->json(['message' => $t['err_required']], 422);
        }

        $file = $request->file('gif');
        if (! $file || ! $file->isValid() || $file->getSize() > 8 * 1024 * 1024) {
            return response()->json(['message' => $t['clip_err_read']], 422);
        }
        $bytes = file_get_contents($file->getRealPath());
        if (substr($bytes, 0, 4) !== 'GIF8') {
            return response()->json(['message' => $t['clip_err_read']], 422);
        }

        $id   = Str::lower(Str::random(10));
        $disk = Storage::disk(config('ticket.disk', 'public'));
        $disk->put("tickets/$id.gif", $bytes, 'public');
        $disk->put("tickets/$id.json", json_encode([
            'name'   => $name,
            'prompt' => $name . ' — Mello.GIF',
            'image'  => "tickets/$id.gif",
            'lang'   => $lang,
            'source' => 'clip',
            'at'     => now()->toIso8601String(),
        ], JSON_UNESCAPED_UNICODE));

        return response()->json(['url' => route('ticket.saved', ['id' => $id])]);
    }

    /** GET /t/{id} — بطاقة محفوظة (رابط المشاركة) */
    public function saved(Request $request, string $id)
    {
        abort_unless(preg_match('/^[a-z0-9]{10}$/', $id), 404);
        $disk = Storage::disk(config('ticket.disk', 'public'));
        abort_unless($disk->exists("tickets/$id.json"), 404);

        $data = json_decode($disk->get("tickets/$id.json"), true) ?: [];

        return $this->renderTicket($request, (string) ($data['name'] ?? ''), [
            'art'      => ! empty($data['image']) ? route('ticket.media', ['file' => basename($data['image'])]) : null,
            'artType'  => str_ends_with((string) ($data['image'] ?? ''), '.gif') ? 'gif' : 'sheet',
            'prompt'   => $data['prompt'] ?? null,
            'shareUrl' => route('ticket.saved', ['id' => $id]),
            'note'     => $request->query('note') === 'off',
        ]);
    }

    /** GET /m/{file} — يعرض الـGIF من مكان الحفظ (يشتغل مع أو بدون Bucket) */
    public function media(string $file)
    {
        abort_unless(preg_match('/^[a-z0-9]{10}(-sheet)?\.(gif|png)$/', $file), 404);
        $disk = Storage::disk(config('ticket.disk', 'public'));
        abort_unless($disk->exists("tickets/$file"), 404);

        return response($disk->get("tickets/$file"), 200, [
            'Content-Type'  => str_ends_with($file, '.gif') ? 'image/gif' : 'image/png',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    /** GET /ticket?name=... — بطاقة بدون توليد (الصورة الافتراضية) */
    public function show(Request $request)
    {
        $name = $this->clean((string) $request->query('name', ''));
        $lang = $this->locale($request);
        $t    = config("ticket.text.$lang");

        if ($name === '') {
            return redirect()->route('home')->withErrors(['name' => $t['err_required']]);
        }
        if (mb_strlen($name) > (int) config('ticket.name_max', 32)) {
            return redirect()->route('home')->withErrors(['name' => $t['err_max']])->withInput(['name' => $name]);
        }

        return $this->renderTicket($request, $name, [
            'art' => null, 'artType' => null, 'prompt' => null, 'note' => false,
            'shareUrl' => route('ticket.show', ['name' => $name, 'v' => 7]),
        ]);
    }

    // ------------------------------------------------------------------

    private function renderTicket(Request $request, string $name, array $extra)
    {
        $lang   = $this->locale($request);
        $seed   = crc32(mb_strtolower($name));
        $flight = config('ticket.flight_prefix', 'RAIC') . '-' . str_pad((string) ($seed % 10000), 4, '0', STR_PAD_LEFT);
        $number = str_pad((string) ($seed % 1000000), 6, '0', STR_PAD_LEFT);

        return view('ticket.show', array_merge([
            'lang'    => $lang,
            't'       => config("ticket.text.$lang"),
            'name'    => $name,
            'flight'  => $flight,
            'number'  => $number,
            'catName' => config('ticket.cat_name', 'Mello'),
            'catSkin' => config('ticket.cat_skin', 'gray'),
            'crewQuestions' => collect(config('ticket.questions'))->map(fn ($q) => $q[$lang])->all(),
            'stage'     => ! empty($extra['art']) ? 'stage-world' : 'stage-print',
        ], $extra));
    }

    /** البرومبت اللي يشوفه الطالب (بلغته) */
    private function displayPrompt(array $a, string $lang, string $crew = 'lelo'): string
    {
        $ar = $lang === 'ar';
        $who = $crew === 'loki' ? 'Loki' : 'Lelo';
        $parts = [$ar ? "GIF متحرك فيه Mello و $who" : "An animated GIF of Mello and $who"];
        foreach (['action', 'world', 'game', 'place', 'colors', 'style', 'extra'] as $k) {
            if (($a[$k] ?? '') !== '') {
                $parts[] = $a[$k];
            }
        }

        return implode(' — ', $parts) . '.';
    }

    /** البرومبت اللي يروح للذكاء الاصطناعي */
    private function apiPrompt(array $a, string $crew = 'lelo'): string
    {
        $all   = config('ticket.characters', []);
        $names = config("ticket.crews.$crew.chars", ['Mello', 'Lelo']);
        $chars = array_map(fn ($n) => $all[$n] ?? $n, $names);
        $lines = [
            'Make a landscape sprite sheet: a grid of 3 columns x 2 rows = SIX keyframes of ONE short, smooth, looping animation (reading order: top row left to right, then bottom row left to right).',
            'The six cells are exactly equal squares with no borders, gutters, labels or numbers between them. The camera never moves: the background stays in exactly the same place in every cell.',
            'Each frame is only a small step after the previous one (like a 6-frame game sprite animation), so playing them in order looks smooth.',
            ...($crew === 'loki'
                ? [
                    'Characters: Loki (the reference image attached) and Mello. Keep Loki looking exactly like his reference:',
                    $all['Loki'] ?? 'Loki',
                    'Mello: a small cute cat on its own — cream-white fur with orange/brown patches on the head and back, pink cheeks, tiny pink nose, big dark eyes. Mello is ONLY the cat: there is NO flying saucer, NO glass dome and NO spaceship anywhere in the image.',
                ]
                : ["Characters (reference images attached: 1st = {$names[0]}, 2nd = {$names[1]}). Keep both looking exactly like their references:", ...$chars]),
            'Both characters are fully visible, centered, and not cropped by the frame edges.',
        ];

        if ($crew === 'loki') {
            $race  = preg_match('/سباق|يتسابق|سيار|rac|car/iu', $a['game']) === 1;
            $place = $a['place'] !== '' ? $a['place'] : ($race ? 'on the street' : 'in the stadium');
            $map   = ['في الملعب' => 'in a football stadium', 'في الفضاء' => 'in outer space among planets and stars', 'في الشارع' => 'on a city street at night with lights', 'على القمر' => 'on the surface of the moon with Earth in the sky',
                      'In the stadium' => 'in a football stadium', 'In space' => 'in outer space among planets and stars', 'On the street' => 'on a city street at night with lights', 'On the moon' => 'on the surface of the moon with Earth in the sky',
                      'سباق سيارات بالشارع' => 'on a city street at night with lights', 'سباق سيارات على القمر' => 'on the surface of the moon with Earth in the sky',
                      'Car race on the street' => 'on a city street at night with lights', 'Car race on the moon' => 'on the surface of the moon with Earth in the sky'];
            $place = $map[$place] ?? $place;
            $lines[] = 'Keep the camera, background and lighting IDENTICAL in all frames; only the characters and the ' . ($race ? 'cars' : 'ball') . ' move a little each frame.';
            if ($race) {
                $lines[] = 'The ONLY action: a fun car race ' . $place . '. Loki and Mello race side by side, both seen from the side, driving to the right.';
                $lines[] = 'Loki drives his own sleek sports race car: low, shiny, metallic turquoise-blue body with white racing stripes and the number 1, open cockpit, big black tires with silver rims, a small rear spoiler.';
                $lines[] = 'Mello (the cat) drives her OWN separate race car — Mello sits in the driver seat holding the steering wheel, NOT on a flying saucer (no saucer in this scene). Her car is a cute rounded pastel-pink and purple race car with the number 2, open cockpit, big black tires with silver rims.';
                $lines[] = 'Both cars are clean, detailed, well-shaped and the same size; both drivers are clearly visible in their cockpits. Wheels spin, exhaust puffs and speed lines move a little each frame.';
                $lines[] = 'There is NO ball and NO football anywhere in the image. Only these two race cars.';
            } else {
                $lines[] = 'The ONLY action: Loki and Mello playing football ' . $place . ' — Loki kicks the ball to Mello, the ball flies, Mello jumps to catch it.';
                $lines[] = 'There are NO cars or vehicles anywhere in the image. Only one football.';
            }
            $lines[] = 'Keep the characters the same size and style in all frames. Sporty, energetic colors with blues and turquoise.';
            $lines[] = 'Art style: authentic retro 16-bit PIXEL ART like a classic game sprite — crisp square pixels, clean dark outlines, limited vibrant palette, no blur, no anti-aliasing, no painterly or 3D look.';
        } else {
            $lines[] = 'Keep EVERYTHING identical between frames — same characters, same size, same position, same camera, same background and lighting.';
            $lines[] = 'Only the small motion of the action changes from frame to frame (like a smooth 4-step animation), so the frames blend into a smooth loop.';
            $lines[] = 'The action to animate: ' . ($a['action'] !== '' ? $a['action'] : 'Mello and Lelo waving happily together');
            if ($a['world'])  $lines[] = 'Place / background: ' . $a['world'];
            if ($a['colors']) $lines[] = 'Color palette: ' . $a['colors'];
            $lines[] = 'Art style: authentic retro 16-bit PIXEL ART like a classic game sprite — crisp square pixels, clean dark outlines, limited vibrant palette, no blur, no anti-aliasing, no painterly or 3D look.';
            if ($a['extra'])  $lines[] = 'Extra details: ' . $a['extra'];
        }
        $lines[] = 'Cute, wholesome and friendly. No text, letters, numbers, watermarks or logos.';

        return implode("\n", $lines);
    }

    private function callOpenAI(string $prompt, string $crew = 'lelo'): string
    {
        $cfg  = config('ticket.ai');
        $refs = array_values(array_filter(array_map(fn ($r) => public_path($r), (array) config("ticket.crews.$crew.refs", $cfg['references'] ?? [])), 'is_file'));
        $base = Http::withToken($cfg['key'])->timeout((int) ($cfg['timeout'] ?? 120))->acceptJson();
        $opts = [
            'model'   => $cfg['model'],
            'prompt'  => $prompt,
            'size'    => $cfg['size'] ?? '1536x1024',
            'quality' => $cfg['quality'] ?? 'low',
            'n'       => 1,
        ];

        // مع صورة Lelo المرجعية → images/edits (عشان تطلع نفس شكلها)
        if ($refs) {
            try {
                $req = clone $base;
                foreach ($refs as $i => $path) {
                    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'jpg' ? 'jpeg' : strtolower(pathinfo($path, PATHINFO_EXTENSION));
                    $req = $req->attach('image[]', file_get_contents($path), "ref$i.$ext", ['Content-Type' => "image/$ext"]);
                }
                $res = $req->post('https://api.openai.com/v1/images/edits', array_map('strval', $opts))
                    ->throw();

                if ($b64 = $res->json('data.0.b64_json')) {
                    return base64_decode($b64);
                }
            } catch (\Throwable $e) {
                Log::info('Reference edit failed, falling back to generation', ['error' => $e->getMessage()]);
            }
        }

        $res = $base->post('https://api.openai.com/v1/images/generations', $opts)->throw();
        $b64 = $res->json('data.0.b64_json');
        if (! $b64) {
            throw new \RuntimeException('No image in response');
        }

        return base64_decode($b64);
    }

    private function fail(Request $request, string $message, int $status = 422)
    {
        return $request->expectsJson()
            ? response()->json(['message' => $message], $status)
            : back()->withErrors(['name' => $message])->withInput();
    }

    private function locale(Request $request): string
    {
        $lang = $request->query('lang', $request->input('lang', session('lang', 'ar')));
        $lang = in_array($lang, ['ar', 'en'], true) ? $lang : 'ar';
        session(['lang' => $lang]);
        app()->setLocale($lang);

        return $lang;
    }

    private function clean(string $v): string
    {
        $v = strip_tags($v);
        $v = preg_replace('/[\p{C}<>]+/u', ' ', $v) ?? '';
        $v = preg_replace('/\s+/u', ' ', $v) ?? '';

        return trim($v);
    }
}
