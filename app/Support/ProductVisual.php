<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\File;

class ProductVisual
{
    /**
     * @return array<string, string>
     */
    public static function imageMap(): array
    {
        return [
            'canecas' => 'images/home/caneca.jpg',
            'caixas' => 'images/home/caixa.jpg',
            'sacolas' => 'images/home/sacola.jpg',
            'topos-de-bolo' => 'images/home/topo.jpg',
            'chaveiros' => 'images/home/chaveiro.jpg',
        ];
    }

    /**
     * Local product photography by slug (public/ paths).
     *
     * @return array<string, list<string>>
     */
    public static function productGalleryMap(): array
    {
        return [
            'caneca-ceramica-branca-325ml' => [
                'images/products/caneca-ceramica-branca-325ml.jpg',
                'images/products/caneca-detalhe.jpg',
                'images/products/caneca-360.jpg',
            ],
            'kit-caneca-personalizada' => [
                'images/products/kit-caneca-personalizada-caixa.jpg',
                'images/products/kit-caneca-personalizada-aberto.jpg',
            ],
            'caixa-personalizada-media' => [
                'images/products/caixa-personalizada-media.jpg',
            ],
            'sacola-kraft-personalizada' => [
                'images/products/sacola-kraft-personalizada.jpg',
            ],
            'topo-de-bolo-acrilico' => [
                'images/products/topo-de-bolo-acrilico.jpg',
            ],
            'chaveiro-acrilico-personalizado' => [
                'images/products/chaveiro-acrilico-personalizado.jpg',
            ],
        ];
    }

    public static function relativePath(?string $categorySlug): ?string
    {
        if (! $categorySlug) {
            return null;
        }

        $relative = self::imageMap()[$categorySlug] ?? null;

        if (! $relative || ! File::exists(public_path($relative))) {
            return null;
        }

        return $relative;
    }

    /**
     * @return list<array{url: string, type: 'image'|'video', path: string}>
     */
    public static function galleryMedia(Product $product): array
    {
        $items = [];

        if ($product->thumbnail_path) {
            $items[] = self::mediaItem($product->thumbnail_path, fromStorage: true);
        }

        foreach ($product->images as $image) {
            if (blank($image->path)) {
                continue;
            }

            $items[] = self::mediaItem($image->path, fromStorage: true);
        }

        $items = self::uniqueMedia($items);

        if ($items !== []) {
            return $items;
        }

        foreach (self::productGalleryMap()[$product->slug] ?? [] as $relative) {
            if (File::exists(public_path($relative))) {
                $items[] = self::mediaItem($relative, fromStorage: false);
            }
        }

        if ($items !== []) {
            return $items;
        }

        $fallback = self::relativePath($product->category?->slug);

        return $fallback ? [self::mediaItem($fallback, fromStorage: false)] : [];
    }

    /**
     * @return list<string> Absolute public URLs for gallery (storage or local public).
     */
    public static function galleryUrls(Product $product): array
    {
        return array_values(array_map(
            fn (array $item): string => $item['url'],
            self::galleryMedia($product),
        ));
    }

    public static function urlForProduct(Product $product): ?string
    {
        foreach (self::galleryMedia($product) as $item) {
            if ($item['type'] === 'image') {
                return $item['url'];
            }
        }

        return null;
    }

    /**
     * @return array{url: string, type: 'image'|'video', path: string}
     */
    private static function mediaItem(string $path, bool $fromStorage): array
    {
        return [
            'path' => $path,
            'type' => ProductMedia::typeFromPath($path),
            'url' => $fromStorage ? asset('storage/'.$path) : asset($path),
        ];
    }

    /**
     * @param  list<array{url: string, type: 'image'|'video', path: string}>  $items
     * @return list<array{url: string, type: 'image'|'video', path: string}>
     */
    private static function uniqueMedia(array $items): array
    {
        $seen = [];
        $unique = [];

        foreach ($items as $item) {
            if (isset($seen[$item['url']])) {
                continue;
            }

            $seen[$item['url']] = true;
            $unique[] = $item;
        }

        return $unique;
    }
}
