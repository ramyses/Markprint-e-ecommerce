<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Support\ProductVisual;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $featured = Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with(['category', 'images'])
            ->take(10)
            ->get();

        if ($featured->count() < 10) {
            $fill = Product::query()
                ->where('is_active', true)
                ->whereNotIn('id', $featured->pluck('id'))
                ->with(['category', 'images'])
                ->take(10 - $featured->count())
                ->get();

            $featured = $featured->concat($fill)->values();
        }

        $promotions = Product::query()
            ->where('is_active', true)
            ->onPromotion()
            ->with(['category', 'images'])
            ->take(8)
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $imageMap = ProductVisual::imageMap();

        $banners = [
            [
                'eyebrow' => 'MarkPrint Design',
                'title' => 'Papelaria que carrega a sua marca.',
                'text' => 'Canecas, caixas, sacolas, topos de bolo e artes sob encomenda com acabamento profissional e prévia antes da produção.',
                'url' => route('catalog'),
                'image' => asset('brand/LOGO COLORIDA SEM FUNDO.png'),
                'image_fit' => 'contain',
            ],
        ];

        $bannerProducts = $promotions->isNotEmpty()
            ? $promotions->take(3)
            : $featured->take(3);

        foreach ($bannerProducts as $product) {
            $productImage = ProductVisual::urlForProduct($product);

            $banners[] = [
                'eyebrow' => $product->isOnPromotion()
                    ? 'Promoção'
                    : ($product->category?->name ?? 'Destaque'),
                'title' => $product->name,
                'text' => $product->short_description ?: 'Personalize com a sua arte e receba prévia antes da produção.',
                'url' => route('products.show', $product),
                'image' => $productImage ?? asset('brand/LOGO COLORIDA SEM FUNDO.png'),
                'image_fit' => $productImage ? 'cover' : 'contain',
                'price' => $product->formattedPrice(),
            ];
        }

        $carousel = $featured->take(4)->map(function (Product $product) {
            return [
                'eyebrow' => $product->category?->name ?? 'Destaque',
                'title' => $product->name,
                'text' => $product->short_description ?: 'Personalize com a sua arte e receba prévia antes da produção.',
                'price' => $product->formattedPrice(),
                'cta' => 'Personalizar',
                'url' => route('products.show', $product),
                'image' => ProductVisual::urlForProduct($product) ?? asset('brand/LOGO COLORIDA SEM FUNDO.png'),
            ];
        })->values()->all();

        if ($carousel === []) {
            $carousel = [
                [
                    'eyebrow' => 'Canecas',
                    'title' => 'Caneca Cerâmica Branca 325ml',
                    'text' => 'Impressão em alta definição com brilho duradouro e prévia da arte antes da produção.',
                    'price' => 'R$ 49,90',
                    'cta' => 'Ver catálogo',
                    'url' => route('catalog', ['categoria' => 'canecas']),
                    'image' => asset('images/home/caneca.jpg'),
                ],
            ];
        }

        $categoryIcons = [
            'canecas' => 'local_cafe',
            'caixas' => 'inventory_2',
            'sacolas' => 'shopping_bag',
            'topos-de-bolo' => 'celebration',
            'chaveiros' => 'key',
        ];

        $categorySubtitles = [
            'canecas' => 'Cerâmica e polímero',
            'caixas' => 'Kits e embalagens',
            'sacolas' => 'Papel e kraft',
            'topos-de-bolo' => 'Acrílico e papel',
            'chaveiros' => 'Acrílico personalizado',
        ];

        return view('store.home', [
            'featured' => $featured,
            'promotions' => $promotions,
            'categories' => $categories,
            'banners' => $banners,
            'carousel' => $carousel,
            'categoryIcons' => $categoryIcons,
            'categorySubtitles' => $categorySubtitles,
            'imageMap' => $imageMap,
        ]);
    }
}
