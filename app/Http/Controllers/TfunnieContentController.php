<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TfunnieContentController extends Controller
{
    public function defaults(): array
    {
        return [
            'section_kicker' => 'Name check',
            'section_title' => 'Do We Know Each Other?',
            'section_intro' => 'Search your name and see a little surprise...',
            'letter_accent' => '#ecdcc2',
            'letter_base' => '#fffaf4',
            'letters' => [
                [
                    'aliases' => ['thanh tinh', 'pham thi thanh tinh', 'tinh'],
                    'name' => 'Thanh Tịnh',
                    'gender' => 'female',
                    'date' => 'Kindergarten friend',
                    'subject' => 'A memory that still feels soft and warm, even when we have not talked for a while.',
                    'body' => "We went to kindergarten together, then life pulled us in different directions. But when I think of you, I still remember the same gentle energy, the same familiar smile, and the same feeling that some friendships never really leave.\n\nIf this letter opens for you, I hope it feels like a small reminder that you are still remembered with care.",
                    'signature' => 'With love from the other side of the letter',
                ],
                [
                    'aliases' => ['ong ich hai', 'ich hai', 'kin'],
                    'name' => 'Ích Hải',
                    'gender' => 'male',
                    'date' => 'High school friend',
                    'subject' => 'For the friend who always feels half summer and half winter.',
                    'body' => 'You are one of the people I always describe with a lot of pride. Sharp when you need to be, steady when things get messy, and always strong enough to keep moving.\n\nThis letter is not trying to summarize you. It is just here to say: I still see you as someone who can do hard things and stay himself while doing them.',
                    'signature' => 'Open slowly, then keep going',
                ],
                [
                    'aliases' => ['hoang nam', 'ho nguyen hoang nam', 'bo bo'],
                    'name' => 'Hoàng Nam',
                    'gender' => 'male',
                    'date' => 'Desk partner era',
                    'subject' => 'For the friend who answers everything with "whatever is fine".',
                    'body' => 'You make things feel lighter in a very specific way. Not because you are careless, but because you know how to keep the chaos moving without losing yourself inside it.\n\nThis letter keeps the same design as every other letter here, but the words still belong only to you.',
                    'signature' => 'Stay wild, stay kind',
                ],
                [
                    'aliases' => ['thang', 'khoa thang', 'nguyen khoa thang', 'mr thang', 'anh thang'],
                    'name' => 'Anh Thắng',
                    'gender' => 'male',
                    'date' => 'Mentor note',
                    'subject' => 'For the person who keeps handing me better tools and sharper thinking.',
                    'body' => 'You have been one of the people who changed the way I work and the way I think. Quietly, consistently, and without needing to make a show of it.\n\nSo this letter is here as a small thank-you. Same frame, same ritual, different color, but the respect underneath is real.',
                    'signature' => 'Always grateful',
                ],
                [
                    'aliases' => ['hoang phu', 'bui hoang phu', 'phu'],
                    'name' => 'Bùi Hoàng Phú',
                    'gender' => 'male',
                    'date' => 'The unread chapter',
                    'subject' => 'For the friend who still leaves a complicated feeling behind.',
                    'body' => 'This letter is more complicated than the others, but the format stays the same. Same envelope, same opening, same quiet stage.\n\nWhat changes is the meaning. Some friendships are easy to name, some are harder to close, and some remain as a lesson whether we like it or not.',
                    'signature' => 'No photos, only the message',
                ],
                [
                    'aliases' => ['phuc', 'nguyen dinh phuc', 'dinh phuc', 'rim'],
                    'name' => 'Đình Phúc',
                    'gender' => 'male',
                    'date' => 'Quiet friend',
                    'subject' => 'For the friend who never fully reveals the ending.',
                    'body' => 'You have always felt like a sealed envelope that still somehow breathes. Quiet, careful, hard to predict, and impossible to reduce to one simple idea.\n\nThis letter keeps the same look as every other one because that is the point: the design stays consistent, but the feeling inside is different every time.',
                    'signature' => 'Still curious',
                ],
                [
                    'aliases' => ['tri', 'nguyen huu tri', 'huu tri'],
                    'name' => 'Nguyễn Hữu Trí',
                    'gender' => 'male',
                    'date' => 'Competitive friend',
                    'subject' => 'For the one who can turn almost anything into a story.',
                    'body' => 'You are the kind of person who can make a room feel sharper just by being in it. Curious, fast, and always one step away from another idea.\n\nSo this letter stays simple and direct. Open it, read it, close it, and move on stronger than before.',
                    'signature' => 'No extra drama needed',
                ],
                [
                    'aliases' => ['ai nghia', 'phan tran ai nghia', 'cuu', 'nghia', 'ai', 'phan tran'],
                    'name' => 'Ái Nghĩa',
                    'gender' => 'female',
                    'date' => 'Autumn energy',
                    'subject' => 'For the friend who feels bright but never flimsy.',
                    'body' => 'You carry a kind of warmth that is easy to notice and hard to forget. Strong, straightforward, and caring in a way that does not need to be loud.\n\nThis letter keeps the same shell as every other letter, but the color leans brighter because that is how I see your energy.',
                    'signature' => 'With a lighter touch',
                ],
                [
                    'aliases' => ['vy', 'khanh vy', 'khánh vy', 'vy vy'],
                    'name' => 'Khánh Vy',
                    'gender' => 'female',
                    'date' => 'Soft-talk friend',
                    'subject' => 'For the person who can hold a lot without making it heavy.',
                    'body' => 'You are one of the safest people to talk to when the mind is too full. This letter is just a reminder that gentleness can still be strong.\n\nSame layout, same opening, same paper. Only the color shifts, and the feeling shifts with it.',
                    'signature' => 'Quietly, sincerely',
                ],
                [
                    'aliases' => ['minh', 'hoang minh', 'hoàng minh', 'minh minh'],
                    'name' => 'Hoàng Minh',
                    'gender' => 'male',
                    'date' => 'Fix-it friend',
                    'subject' => 'For the one who shows up with logic when things break.',
                    'body' => 'This one stays in a darker tone because that fits the way you move through problems: calm, contained, and reliable under pressure.\n\nThe letter itself is still the same shape as everyone else’s. That part does not change. Only the color and the message do.',
                    'signature' => 'Built for the hard problems',
                ],
                [
                    'aliases' => ['giang', 'huong giang', 'hương giang', 'giang giang'],
                    'name' => 'Hương Giang',
                    'gender' => 'female',
                    'date' => 'Bright friend',
                    'subject' => 'For the friend who makes the room feel warmer.',
                    'body' => 'You bring brightness without forcing it. That matters. Some people shine loudly. Others make everything around them feel lighter.\n\nThis letter is one of the lighter-toned ones, because the design follows the same rule, but the color can still carry the personality.',
                    'signature' => 'Keep glowing',
                ],
                [
                    'aliases' => ['rachel', 'user', 'antigravity'],
                    'name' => 'Rachel',
                    'gender' => 'female',
                    'date' => 'Build partner',
                    'subject' => 'For the person who helps turn ideas into things that actually work.',
                    'body' => 'You are part of the reason this page exists in the first place. That deserves a letter more than a picture.\n\nSo this space stays minimal, cinematic, and consistent. Same layout for everyone, just a different color wash for each person.',
                    'signature' => 'Thank you for building with me',
                ],
            ],
        ];
    }

    public function generateAliasesFromName(string $name): array
    {
        $normalized = preg_replace('/\s+/', ' ', trim(mb_strtolower($name)));
        $ascii = preg_replace('/[^\pL\pN ]/u', '', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $normalized) ?: $normalized);
        $ascii = preg_replace('/\s+/', ' ', trim($ascii));
        $parts = array_values(array_filter(explode(' ', $ascii)));
        if ($parts === []) {
            return [];
        }

        $aliases = [];
        $count = count($parts);
        for ($i = 0; $i < $count; $i++) {
            $suffix = implode(' ', array_slice($parts, $i));
            $aliases[] = $suffix;
            $aliases[] = str_replace(' ', '', $suffix);
        }

        $aliases[] = $ascii;
        $aliases[] = str_replace(' ', '', $ascii);
        $aliases[] = end($parts);

        return array_values(array_unique(array_filter($aliases)));
    }

    public function edit(): View
    {
        $content = SiteContent::where('slug', 'tfunnie-about')->first();
        $payload = array_replace($this->defaults(), $content?->payload ?? []);

        return view('admin.tfunnie-edit', [
            'content' => $content,
            'payload' => $payload,
            'defaults' => $this->defaults(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'section_kicker' => ['required', 'string', 'max:120'],
            'section_title' => ['required', 'string', 'max:200'],
            'section_intro' => ['required', 'string', 'max:300'],
            'letter_accent' => ['required', 'string', 'max:20'],
            'letter_base' => ['required', 'string', 'max:20'],
            'letters' => ['required', 'array', 'min:1'],
            'letters.*.aliases' => ['required', 'string'],
            'letters.*.name' => ['required', 'string', 'max:120'],
            'letters.*.gender' => ['required', 'in:female,male'],
            'letters.*.content' => ['required', 'string'],
            'letters.*.subject' => ['nullable', 'string', 'max:255'],
            'letters.*.signature' => ['nullable', 'string', 'max:160'],
            'letters.*.date' => ['nullable', 'string', 'max:120'],
        ]);

        $letters = array_map(function (array $letter): array {
            $aliases = array_values(array_filter(array_map(
                fn ($alias) => trim($alias),
                preg_split('/[,\n]+/', $letter['aliases'])
            )));

            if ($aliases === []) {
                $aliases = $this->generateAliasesFromName($letter['name']);
            }

            return [
                'aliases' => $aliases,
                'name' => trim($letter['name']),
                'gender' => $letter['gender'],
                'date' => trim($letter['date'] ?? ''),
                'body' => trim($letter['content']),
                'subject' => '',
                'signature' => '',
            ];
        }, $data['letters']);

        SiteContent::updateOrCreate(
            ['slug' => 'tfunnie-about'],
            [
                'title' => 'TFUNNIE About',
                'payload' => [
                    'section_kicker' => $data['section_kicker'],
                    'section_title' => $data['section_title'],
                    'section_intro' => $data['section_intro'],
                    'letter_accent' => $data['letter_accent'],
                    'letter_base' => $data['letter_base'],
                    'letters' => $letters,
                ],
            ]
        );

        return back()->with('status', 'Saved.');
    }

    public function destroyLetter(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'index' => ['required', 'integer', 'min:0'],
        ]);

        $content = SiteContent::where('slug', 'tfunnie-about')->first();
        if (! $content) {
            return back()->with('status', 'Nothing to delete.');
        }

        $payload = array_replace($this->defaults(), $content->payload ?? []);
        $letters = array_values($payload['letters'] ?? []);

        if (! array_key_exists($data['index'], $letters)) {
            return back()->with('status', 'Nothing to delete.');
        }

        array_splice($letters, $data['index'], 1);

        SiteContent::updateOrCreate(
            ['slug' => 'tfunnie-about'],
            [
                'title' => 'TFUNNIE About',
                'payload' => array_merge($payload, ['letters' => $letters]),
            ]
        );

        return back()->with('status', 'Deleted.');
    }
}
