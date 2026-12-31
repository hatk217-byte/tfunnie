<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class Wrap2026Controller extends Controller
{
    public const SLUG = 'tfunnie-wrap2026';

    public function defaults(): array
    {
        return [
            ['id' => 'default-01', 'note' => "I chose to open 2026 with a pic of my 'lil baby sis', a reminder of the genuine love i gave and received at the start of the yr.", 'img' => '/wrap2026/01.jpg?v=2', 'type' => 'image', 'fit' => 'contain', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-02', 'note' => "I thought love wasn't that hard, so I got a little greedy and asked Ông Táo for both love and career success this year (heheeeeeee)", 'img' => '/wrap2026/01-2.jpg?v=3', 'type' => 'image', 'fit' => 'contain', 'bg' => '#240000', 'spotifyTrackId' => ''],
            ['id' => 'default-03', 'note' => "So busy that I only had the last two days of the year to get things ready. But if 2027 could be just as busy, I'd happily sign up for it again (điêu đó)", 'img' => '/wrap2026/02.jpg?v=2', 'type' => 'image', 'fit' => 'contain', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-04', 'note' => '', 'img' => '/wrap2026/03.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => '3qhlB30KknSejmIvZZLjOD'],
            ['id' => 'default-05', 'note' => "my four little ones. i teach them english for free, ngl i stress them out a lot tho. if u ask them who they're most scared of in the family rn, it's def me.\na little flex, this is one of my biggest wins in 2026. they knew zero english at first, and now they're picking it up so fast and doing great!\nso proud of u guys, hehe 💚", 'img' => '/wrap2026/04.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-06', 'note' => 'Về quê - my ABSOLUTE favorite part of 2026', 'img' => '/wrap2026/05.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-07', 'note' => "Actually: 'Vẫn như lúc trước, nhưng KIÊN CƯỜNG hơn'", 'img' => '/wrap2026/06.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-08', 'note' => 'Off social for a bitttttt, cuz I gotta focus on what I need to do', 'img' => '/wrap2026/07.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-09', 'note' => "no pics cuz i didn't take any, but i met up w my mentor way more this yr than before.\n\nanh Thắng, a big bro, teacher, fairy godfather, whatever u wanna call him. thank god for him, made my year so so so much lighter.\n\nwe didn't even work on any projects together and he never gave me a straight answer, just small hints so i could figure it out myself. so lucky, i'm actually so so so lucky and superrrrrrrrrr grateful.", 'img' => '/wrap2026/08.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-10', 'note' => 'unlocked a new friendship this year, truly appreciate it', 'img' => '/wrap2026/09.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-11', 'note' => 'probably the last time all 4 of us hang out together this year', 'img' => '/wrap2026/10.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-12', 'note' => "being around these kids is such a fun highlight of my yr. they're super smart, kind, nice, and literally work hard play hard", 'img' => '/wrap2026/11.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-13', 'note' => "just the queen of working at 'cà phê cóc'. Fa has her grade 10 exam this yr so she goes to extra classes all the time. i drive her every day, so i just sit at random street coffee shops nearby to work. pretty sure i've tried every cà phê cóc in DN this year 🌝", 'img' => '/wrap2026/12.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-14', 'note' => "when they were super stressed, i was just as stressed cuz i was studying for the high school exam w them ((=  and once again, i gotta admit u guys are actually so 'BÁ KHÍ'", 'img' => '/wrap2026/12-2.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-15', 'note' => "when i fell into the sea, the first thing they asked was 'where's the paddle Ha, dont lose it or we gotta pay for it' =)) (jk, cuz im the one who's gonna leave them out in the sea lol)", 'img' => '/wrap2026/12-3.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-16', 'note' => "idk how to explain it, but i got super stressed for no reason, maybe cuz i was too busy, or life was too peaceful for too long until i couldn't take it anymore. it was a really hard time to get through, even tho nothing bad happened before that. felt like i was getting depressed. ugh thinking back still makes it hard to breathe, even now, i close my eyes and still feel it.", 'img' => '/wrap2026/12-4.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-17', 'note' => 'i love watching fireworks, wanna watch together?', 'video' => '/wrap2026/fireworks.mp4', 'type' => 'video', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-18', 'note' => "what pulled me outta my depression is going back to my dad's hometown", 'img' => '/wrap2026/19.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-19', 'note' => "u guys are gonna see me at the pub way more than at my desk, and stepping outta the house at 10 pm instead of having to be home by 10, well...", 'img' => '/wrap2026/20.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-20', 'note' => "honoring my ancestors every year. i pray for a lot of things, but what matters most is just wishing them peace.", 'img' => '/wrap2026/21.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-21', 'note' => "tbh this was the year i traveled the most, waking up in a new hotel every night, and i kinda love this hobby 🌝", 'img' => '/wrap2026/22.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-22', 'note' => "nothing boosts my mood like watching sports. i look up to them so much, really hoping to see them in person next year.", 'img' => '/wrap2026/23.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-23', 'note' => "using my 'con gái mẹ Thuý' privilege to experience things only she can give. i met real life superheroes who don't wear capes\n(no pics btw, cuz i never take photos during important moments anyway .-.)", 'img' => '/wrap2026/24.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-24', 'note' => "my first collab project ever. this idea came to me while i was driving (every project comes up when I'm driving ((((= ), then i felt this sudden urge to start right away. and luckily, the person i wanted to team up with said yes, such a crazy year.", 'img' => '/wrap2026/25.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-25', 'note' => "hangout with my boss's wife, yep, i'm just that loved 💕", 'img' => '/wrap2026/26.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-26', 'note' => "one thing on my wish list was learning the piano to play for the kids, and i acutally did itttt", 'img' => '/wrap2026/27.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-27', 'note' => "somehow all the friends i made this year are from different countries, so many fun stories to tell", 'img' => '/wrap2026/28.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-28', 'note' => 'my hero', 'img' => '/wrap2026/29.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-29', 'note' => "got my project to top 1 on gg job postings, plus a few other achievements, yupp. whenever my mood drops, they lift me right back up", 'img' => '/wrap2026/30.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-30', 'note' => "with my crazy schedule where day and night don't even matter anymore, health is definitely the top priority. i finally accepted eating more to have the strength to fight through it, and honestly, my mom's cooking is just so so so sooooo good.", 'img' => '/wrap2026/31.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
            ['id' => 'default-31', 'note' => "there's still a lot to wrap up, but this year has been crazily busy for me. what i did best was definitely being 'con gái lớn mẹ Thuý', stepping into mom's shoes and handling everything she used to do, for her, and for our family while chasing my own goals side by side. so well, it was hectic for sure, but so worth it. i did things i never thought i could, and i've already mapped out a super clear plan for next year. gotta remind myself that no effort goes without results, and no sacrifice ever comes easy.\ntoo proud of you khanh ha, you did a really really really amazing year again.", 'img' => '/wrap2026/32.jpg', 'type' => 'image', 'fit' => 'cover', 'bg' => '', 'spotifyTrackId' => ''],
        ];
    }

    public function getMoments(): array
    {
        $record = SiteContent::where('slug', self::SLUG)->first();
        if (!$record || !isset($record->payload['moments'])) {
            return $this->defaults();
        }

        return array_values($record->payload['moments']);
    }

    public function getPublicMoments(): array
    {
        return array_values(array_filter(
            $this->getMoments(),
            fn (array $m) => empty($m['hidden'])
        ));
    }

    private function saveMoments(array $moments): void
    {
        SiteContent::updateOrCreate(
            ['slug' => self::SLUG],
            [
                'title' => 'TFUNNIE 2026 Archive',
                'payload' => ['moments' => array_values($moments)],
            ]
        );
    }

    private function storeUploadedMedia($file): array
    {
        $dir = storage_path('app/public/wrap2026-media');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $isVideo = in_array($ext, ['mp4', 'webm', 'mov'], true)
            || str_starts_with((string) $file->getMimeType(), 'video/');

        $filename = date('YmdHis') . '_' . Str::random(6) . '.' . $ext;
        $file->move($dir, $filename);

        $url = '/wrap2026-media/' . $filename;

        return $isVideo
            ? ['type' => 'video', 'video' => $url, 'img' => '']
            : ['type' => 'image', 'img' => $url, 'video' => ''];
    }

    private function deleteUploadedMediaIfManaged(array $moment): void
    {
        foreach ([$moment['img'] ?? '', $moment['video'] ?? ''] as $relPath) {
            if (!$relPath || !str_starts_with($relPath, '/wrap2026-media/')) {
                continue;
            }
            $safe = basename(parse_url($relPath, PHP_URL_PATH) ?: $relPath);
            foreach ([storage_path('app/public/wrap2026-media/' . $safe), public_path('wrap2026-media/' . $safe)] as $fullPath) {
                if (is_file($fullPath)) {
                    @unlink($fullPath);
                }
            }
        }
    }

    public function edit(): View
    {
        return view('admin.wrap2026-edit', [
            'moments' => $this->getMoments(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'media' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov', 'max:25600'],
            'note' => ['nullable', 'string'],
            'fit' => ['required', 'in:cover,contain'],
            'bg' => ['nullable', 'string', 'max:30'],
            'spotifyTrackId' => ['nullable', 'string', 'max:120'],
            'position' => ['nullable', 'in:top,bottom'],
        ]);

        $moments = $this->getMoments();
        $media = $this->storeUploadedMedia($request->file('media'));

        $newMoment = array_merge([
            'id' => Str::uuid()->toString(),
            'note' => trim((string) $request->input('note', '')),
            'fit' => $request->input('fit', 'cover'),
            'bg' => trim((string) $request->input('bg', '')),
            'spotifyTrackId' => $this->extractSpotifyTrackId((string) $request->input('spotifyTrackId', '')),
        ], $media);

        if ($request->input('position') === 'top') {
            array_unshift($moments, $newMoment);
        } else {
            $moments[] = $newMoment;
        }

        $this->saveMoments($moments);

        return redirect()->route('admin.wrap2026.edit')->with('status', 'Added new moment.');
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'id' => ['required', 'string'],
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,webm,mov', 'max:25600'],
            'note' => ['nullable', 'string'],
            'fit' => ['required', 'in:cover,contain'],
            'bg' => ['nullable', 'string', 'max:30'],
            'spotifyTrackId' => ['nullable', 'string', 'max:120'],
        ]);

        $id = $request->input('id');
        $moments = $this->getMoments();

        foreach ($moments as $idx => $moment) {
            if (($moment['id'] ?? null) !== $id) {
                continue;
            }

            $updated = $moment;
            $updated['note'] = trim((string) $request->input('note', ''));
            $updated['fit'] = $request->input('fit', 'cover');
            $updated['bg'] = trim((string) $request->input('bg', ''));
            $updated['spotifyTrackId'] = $this->extractSpotifyTrackId((string) $request->input('spotifyTrackId', ''));

            if ($request->hasFile('media')) {
                $this->deleteUploadedMediaIfManaged($moment);
                $media = $this->storeUploadedMedia($request->file('media'));
                $updated = array_merge($updated, $media);
            }

            $moments[$idx] = $updated;
            $this->saveMoments($moments);

            return redirect()->route('admin.wrap2026.edit')->with('status', 'Updated moment #' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) . '.');
        }

        return redirect()->route('admin.wrap2026.edit')->with('status', 'Moment not found.');
    }

    public function move(Request $request): RedirectResponse
    {
        $request->validate([
            'id' => ['required', 'string'],
            'direction' => ['required', 'in:up,down'],
        ]);

        $id = $request->input('id');
        $direction = $request->input('direction');
        $moments = $this->getMoments();
        $count = count($moments);

        foreach ($moments as $idx => $moment) {
            if (($moment['id'] ?? null) !== $id) {
                continue;
            }

            $targetIdx = $direction === 'up' ? $idx - 1 : $idx + 1;
            if ($targetIdx >= 0 && $targetIdx < $count) {
                $tmp = $moments[$targetIdx];
                $moments[$targetIdx] = $moments[$idx];
                $moments[$idx] = $tmp;
                $this->saveMoments($moments);
            }
            break;
        }

        return redirect()->route('admin.wrap2026.edit')->with('status', 'Reordered moments.');
    }

    public function toggleVisibility(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $request->validate([
            'id' => ['required', 'string'],
        ]);

        $id = $request->input('id');
        $moments = $this->getMoments();

        foreach ($moments as $idx => $moment) {
            if (($moment['id'] ?? null) !== $id) {
                continue;
            }

            $isNowHidden = empty($moment['hidden']);
            $moments[$idx]['hidden'] = $isNowHidden;
            $this->saveMoments($moments);

            if ($request->expectsJson()) {
                $visibleCount = count(array_filter($moments, fn ($m) => empty($m['hidden'])));
                return response()->json([
                    'ok' => true,
                    'hidden' => $isNowHidden,
                    'visibleCount' => $visibleCount,
                    'totalCount' => count($moments),
                ]);
            }

            $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
            $label = $isNowHidden ? "Hidden moment #{$num}." : "Shown moment #{$num}.";

            return redirect()->route('admin.wrap2026.edit')->with('status', $label);
        }

        return redirect()->route('admin.wrap2026.edit')->with('status', 'Moment not found.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $id = (string) $request->input('id');
        $moments = $this->getMoments();
        $remaining = [];

        foreach ($moments as $moment) {
            if (($moment['id'] ?? null) === $id) {
                $this->deleteUploadedMediaIfManaged($moment);
                continue;
            }
            $remaining[] = $moment;
        }

        $this->saveMoments($remaining);

        return redirect()->route('admin.wrap2026.edit')->with('status', 'Deleted moment.');
    }

    private function extractSpotifyTrackId(string $input): string
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            return '';
        }
        if (preg_match('#track/([A-Za-z0-9]+)#', $trimmed, $m)) {
            return $m[1];
        }
        return $trimmed;
    }
}
