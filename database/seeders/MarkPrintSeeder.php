<?php

namespace Database\Seeders;

use App\Enums\CustomerType;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class MarkPrintSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@markprint.local'],
            [
                'name' => 'Admin MarkPrint',
                'phone' => '(11) 90000-0000',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'cliente@markprint.local'],
            [
                'name' => 'Cliente Demo',
                'phone' => '(11) 98888-8888',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ],
        );

        Customer::query()->updateOrCreate(
            ['document' => '04252011000110'],
            [
                'type' => CustomerType::Company,
                'name' => 'Marina Souza',
                'email' => 'compras@acme.example',
                'phone' => '(11) 97777-1234',
                'company_name' => 'Acme Comunicação Visual LTDA',
                'trade_name' => 'Acme Brindes',
            ],
        );

        $catalog = [
            [
                'name' => 'Canecas',
                'slug' => 'canecas',
                'description' => 'Canecas personalizadas por sublimação.',
                'products' => [
                    [
                        'name' => 'Caneca Cerâmica Branca 325ml',
                        'slug' => 'caneca-ceramica-branca-325ml',
                        'sku' => 'CAN-325-B',
                        'price_cents' => 3990,
                        'compare_at_cents' => 4990,
                        'stock' => 50,
                        'short_description' => 'Ideal para sublimação. Envie sua arte em PNG/PDF e receba prévia antes da produção.',
                        'description' => "A caneca personalizada MarkPrint é perfeita para criar um presente exclusivo e cheio de personalidade.\n\nPersonalize com foto, nome, frase, logotipo ou arte de sua escolha.\n\nProduzida em cerâmica de qualidade, com capacidade de 325ml — ideal para café, chá e cappuccino.\n\nFluxo simples: envie a arte, revise a prévia com a gente e só então vamos para produção.",
                        'options' => [
                            'Acabamento' => ['Brilho', 'Fosco'],
                        ],
                    ],
                    [
                        'name' => 'Kit caneca personalizada',
                        'slug' => 'kit-caneca-personalizada',
                        'sku' => 'KIT-CAN-01',
                        'price_cents' => 5800,
                        'stock' => 40,
                        'short_description' => 'Caixa personalizada, caneca branca personalizada e um cartão personalizado. Feito no tema de sua preferência.',
                        'description' => "Kit completo MarkPrint para presente: caixa personalizada, caneca cerâmica branca personalizada e cartão personalizado.\n\nTudo no tema que você escolher — música, romance, aniversário, marca ou arte própria.\n\nEnvie referências ou a arte pronta; nossa equipe prepara a prévia antes da produção.",
                        'options' => [
                            'Acabamento da caneca' => ['Brilho', 'Fosco'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Caixas',
                'slug' => 'caixas',
                'description' => 'Caixas personalizadas para presentes e eventos.',
                'products' => [
                    [
                        'name' => 'Caixa Personalizada Média',
                        'slug' => 'caixa-personalizada-media',
                        'sku' => 'CX-M',
                        'price_cents' => 2990,
                        'stock' => 80,
                        'short_description' => 'Caixa com impressão personalizada.',
                        'options' => [
                            'Tamanho' => ['P', 'M', 'G'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Sacolas',
                'slug' => 'sacolas',
                'description' => 'Sacolas personalizadas para marcas e eventos.',
                'products' => [
                    [
                        'name' => 'Sacola Kraft Personalizada',
                        'slug' => 'sacola-kraft-personalizada',
                        'sku' => 'SAC-KRAFT',
                        'price_cents' => 1990,
                        'stock' => 100,
                        'short_description' => 'Sacola kraft com arte sob medida.',
                        'options' => [
                            'Alça' => ['Papel', 'Cordão'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Topos de bolo',
                'slug' => 'topos-de-bolo',
                'description' => 'Topos de bolo personalizados.',
                'products' => [
                    [
                        'name' => 'Topo de Bolo Acrílico',
                        'slug' => 'topo-de-bolo-acrilico',
                        'sku' => 'TOPO-ACR',
                        'price_cents' => 3990,
                        'stock' => 40,
                        'short_description' => 'Topo em acrílico com nome/tema do evento.',
                        'options' => [
                            'Tamanho' => ['15cm', '20cm'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Chaveiros',
                'slug' => 'chaveiros',
                'description' => 'Chaveiros personalizados para marcas, eventos e presentes.',
                'products' => [
                    [
                        'name' => 'Chaveiro Acrílico Personalizado',
                        'slug' => 'chaveiro-acrilico-personalizado',
                        'sku' => 'CHV-ACR',
                        'price_cents' => 1490,
                        'compare_at_cents' => 1990,
                        'stock' => 120,
                        'short_description' => 'Chaveiro em acrílico com a sua arte, logo ou frase.',
                        'description' => "O chaveiro personalizado MarkPrint é prático, leve e ótimo para brindes, eventos e presentes.\n\nProduzido em acrílico com impressão nítida — envie logo, foto, nome ou frase.\n\nFluxo simples: envie a arte, revise a prévia com a gente e só então vamos para produção.",
                        'options' => [
                            'Formato' => ['Redondo', 'Retangular', 'Coração'],
                        ],
                    ],
                ],
            ],
        ];

        foreach ($catalog as $index => $categoryData) {
            $category = Category::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'name' => $categoryData['name'],
                    'description' => $categoryData['description'],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ],
            );

            foreach ($categoryData['products'] as $productData) {
                $product = Product::query()->updateOrCreate(
                    ['slug' => $productData['slug']],
                    [
                        'category_id' => $category->id,
                        'name' => $productData['name'],
                        'sku' => $productData['sku'],
                        'type' => 'configurable',
                        'short_description' => $productData['short_description'],
                        'description' => $productData['description'] ?? $productData['short_description'],
                        'price_cents' => $productData['price_cents'],
                        'compare_at_cents' => $productData['compare_at_cents'] ?? null,
                        'stock' => $productData['stock'],
                        'track_stock' => true,
                        'allows_artwork_upload' => true,
                        'allows_custom_text' => true,
                        'is_active' => true,
                        'is_featured' => true,
                    ],
                );

                foreach ($productData['options'] as $optionName => $values) {
                    $option = ProductOption::query()->updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'slug' => Str::slug($optionName),
                        ],
                        [
                            'name' => $optionName,
                            'type' => 'select',
                            'is_required' => true,
                            'sort_order' => 1,
                        ],
                    );

                    foreach ($values as $valueIndex => $label) {
                        $option->values()->updateOrCreate(
                            ['value' => Str::slug($label)],
                            [
                                'label' => $label,
                                'price_adjustment_cents' => 0,
                                'sort_order' => $valueIndex + 1,
                            ],
                        );
                    }
                }
            }
        }
    }
}
