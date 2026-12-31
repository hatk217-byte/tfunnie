<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ConstellationController extends Controller
{
    public const SLUG = 'tfunnie-constellation';

    public function defaults(): array
    {
        $items = [
            ['src' => '/ich_hai.jpg'],
            ['src' => '/hoang_nam.jpg'],
            ['src' => '/constellation/01.jpg'],
            ['src' => '/constellation/02.jpg'],
            ['src' => '/constellation/03.jpg'],
            ['src' => '/constellation/04.jpg'],
            ['src' => '/constellation/05.jpg'],
            ['src' => '/constellation/06.jpg'],
            ['src' => '/constellation/07.jpg'],
            ['src' => '/child_photo.jpg'],
            ['src' => '/constellation/09.jpg'],
            ['src' => '/constellation/10.jpg'],
            ['src' => '/constellation/13.jpg'],
            ['src' => '/constellation/16.jpg'],
            ['src' => '/constellation/17.jpg'],
            ['src' => '/constellation/18.jpg', 'pos' => 'center 20%'],
            ['src' => '/thanh_tinh.jpg'],
            ['src' => '/constellation/c1.jpg'],
            ['src' => '/constellation/c2.jpg'],
            ['src' => '/constellation/c3.jpg'],
            ['src' => '/constellation/c4.jpg'],
            ['src' => '/constellation/c5.jpg'],
            ['src' => '/constellation/c6.jpg'],
            ['src' => '/constellation/c7.jpg'],
            ['src' => '/constellation/c8.jpg'],
            ['src' => '/constellation/c9.jpg'],
            ['src' => '/constellation/c10.jpg'],
            ['src' => '/constellation/c11.jpg'],
            ['src' => '/constellation/c13.jpg'],
            ['src' => '/constellation/c14.jpg'],
            ['src' => '/constellation/c15.jpg'],
            ['src' => '/constellation/c16.jpg'],
            ['src' => '/constellation/c17.jpg'],
            ['src' => '/constellation/c18.jpg'],
            ['src' => '/constellation/c19.jpg'],
            ['src' => '/constellation/c20.jpg'],
        ];

        return array_map(function (array $item, int $idx): array {
            return [
                'id' => 'constellation-' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'src' => $item['src'],
                'pos' => $item['pos'] ?? '',
                'hidden' => false,
            ];
        }, $items, array_keys($items));
    }

    public function getPhotos(): array
    {
        $record = SiteContent::where('slug', self::SLUG)->first();
        if (!$record || !isset($record->payload['photos'])) {
            return $this->defaults();
        }

        return array_values($record->payload['photos']);
    }

    public function getPublicPhotos(): array
    {
        return array_values(array_filter(
            $this->getPhotos(),
            fn (array $p) => empty($p['hidden'])
        ));
    }

    private function savePhotos(array $photos): void
    {
        SiteContent::updateOrCreate(
            ['slug' => self::SLUG],
            [
                'title' => 'TFUNNIE Constellation',
                'payload' => ['photos' => array_values($photos)],
            ]
        );
    }

    private function deleteUploadedFileIfManaged(array $photo): void
    {
        $src = $photo['src'] ?? '';
        if (!$src || !str_starts_with($src, '/constellation-media/')) {
            return;
        }
        $safe = basename(parse_url($src, PHP_URL_PATH) ?: $src);
        foreach ([storage_path('app/public/constellation-media/' . $safe), public_path('constellation-media/' . $safe)] as $fullPath) {
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }

    public function edit(): View
    {
        return view('admin.constellation-edit', [
            'photos' => $this->getPhotos(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'max:12288'],
            'image_urls' => ['nullable', 'string'],
            'position' => ['nullable', 'in:top,bottom'],
        ]);

        $newItems = [];

        if ($request->hasFile('photos')) {
            $dir = storage_path('app/public/constellation-media');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            foreach ($request->file('photos') as $file) {
                $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                $filename = date('YmdHis') . '_' . Str::random(6) . '.' . $ext;
                $file->move($dir, $filename);

                $newItems[] = [
                    'id' => Str::uuid()->toString(),
                    'src' => '/constellation-media/' . $filename,
                    'pos' => '',
                    'hidden' => false,
                ];
            }
        }

        $rawUrls = trim((string) $request->input('image_urls', ''));
        if ($rawUrls !== '') {
            $lines = preg_split('/\r\n|\r|\n/', $rawUrls) ?: [];
            foreach ($lines as $line) {
                $url = trim($line);
                if ($url === '') {
                    continue;
                }
                if (!str_starts_with($url, 'http://') && !str_starts_with($url, 'https://') && !str_starts_with($url, '/')) {
                    continue;
                }
                $newItems[] = [
                    'id' => Str::uuid()->toString(),
                    'src' => $url,
                    'pos' => '',
                    'hidden' => false,
                ];
            }
        }

        if ($newItems === []) {
            return redirect()->route('admin.constellation.edit')->withErrors(['photos' => 'Please upload at least one image or paste an image URL.']);
        }

        $photos = $this->getPhotos();
        if ($request->input('position') === 'top') {
            $photos = array_merge($newItems, $photos);
        } else {
            $photos = array_merge($photos, $newItems);
        }

        $this->savePhotos($photos);

        return redirect()->route('admin.constellation.edit')->with('status', 'Added ' . count($newItems) . ' photo(s).');
    }

    public function toggleVisibility(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'id' => ['required', 'string'],
        ]);

        $id = $request->input('id');
        $photos = $this->getPhotos();

        foreach ($photos as $idx => $photo) {
            if (($photo['id'] ?? null) !== $id) {
                continue;
            }

            $isNowHidden = empty($photo['hidden']);
            $photos[$idx]['hidden'] = $isNowHidden;
            $this->savePhotos($photos);

            if ($request->expectsJson()) {
                $visibleCount = count(array_filter($photos, fn ($p) => empty($p['hidden'])));
                return response()->json([
                    'ok' => true,
                    'hidden' => $isNowHidden,
                    'visibleCount' => $visibleCount,
                    'totalCount' => count($photos),
                ]);
            }

            return redirect()->route('admin.constellation.edit')->with('status', $isNowHidden ? 'Photo hidden.' : 'Photo shown.');
        }

        return $request->expectsJson()
            ? response()->json(['ok' => false], 404)
            : redirect()->route('admin.constellation.edit')->with('status', 'Photo not found.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['string'],
        ]);

        $photos = $this->getPhotos();
        $byId = [];
        foreach ($photos as $photo) {
            if (!empty($photo['id'])) {
                $byId[$photo['id']] = $photo;
            }
        }

        $ordered = [];
        foreach ($request->input('ids') as $id) {
            if (isset($byId[$id])) {
                $ordered[] = $byId[$id];
                unset($byId[$id]);
            }
        }
        foreach ($byId as $remaining) {
            $ordered[] = $remaining;
        }

        $this->savePhotos($ordered);

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $id = (string) $request->input('id');
        $photos = $this->getPhotos();
        $remaining = [];

        foreach ($photos as $photo) {
            if (($photo['id'] ?? null) === $id) {
                $this->deleteUploadedFileIfManaged($photo);
                continue;
            }
            $remaining[] = $photo;
        }

        $this->savePhotos($remaining);

        return redirect()->route('admin.constellation.edit')->with('status', 'Deleted photo.');
    }
}
