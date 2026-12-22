<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Support\ProductMedia;
use App\Support\ProductVisual;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class ProductMediaAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_product_create_page_exposes_media_upload_section(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/products/create')
            ->assertOk()
            ->assertSee('Mídia', false)
            ->assertSee('Capa / miniatura', false)
            ->assertSee('Galeria', false);
    }

    public function test_product_gallery_serves_uploaded_image_and_video_from_storage(): void
    {
        Storage::fake('public');

        $product = Product::factory()->create([
            'thumbnail_path' => 'products/thumbnails/capa.jpg',
        ]);

        ProductImage::query()->create([
            'product_id' => $product->id,
            'path' => 'products/gallery/detalhe.png',
            'alt' => 'Detalhe',
            'sort_order' => 0,
        ]);

        ProductImage::query()->create([
            'product_id' => $product->id,
            'path' => 'products/gallery/demo.mp4',
            'alt' => 'Vídeo',
            'sort_order' => 1,
        ]);

        $product->load('images');

        $media = ProductVisual::galleryMedia($product);

        $this->assertCount(3, $media);
        $this->assertSame('image', $media[0]['type']);
        $this->assertSame('image', $media[1]['type']);
        $this->assertSame('video', $media[2]['type']);
        $this->assertStringContainsString('/storage/products/thumbnails/capa.jpg', $media[0]['url']);
        $this->assertStringContainsString('/storage/products/gallery/demo.mp4', $media[2]['url']);
        $this->assertSame($media[0]['url'], ProductVisual::urlForProduct($product));

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('/storage/products/gallery/demo.mp4', false)
            ->assertSee('controls', false);
    }

    public function test_product_card_prefers_image_over_video_for_cover(): void
    {
        $product = Product::factory()->create([
            'thumbnail_path' => null,
        ]);

        ProductImage::query()->create([
            'product_id' => $product->id,
            'path' => 'products/gallery/only-video.mp4',
            'sort_order' => 0,
        ]);

        ProductImage::query()->create([
            'product_id' => $product->id,
            'path' => 'products/gallery/cover.webp',
            'sort_order' => 1,
        ]);

        $product->load('images');

        $this->assertStringContainsString(
            '/storage/products/gallery/cover.webp',
            (string) ProductVisual::urlForProduct($product),
        );
    }

    public function test_media_validation_accepts_image_and_video_and_rejects_other_files(): void
    {
        $image = UploadedFile::fake()->image('foto.jpg');
        $video = UploadedFile::fake()->create('demo.mp4', 1024, 'video/mp4');
        $pdf = UploadedFile::fake()->create('arte.pdf', 100, 'application/pdf');
        $php = UploadedFile::fake()->create('shell.php', 10, 'text/plain');

        $imageRules = [
            'file',
            'mimetypes:'.implode(',', ProductMedia::IMAGE_MIMES),
            'extensions:'.implode(',', ProductMedia::IMAGE_EXTENSIONS),
            'max:'.ProductMedia::IMAGE_MAX_KILOBYTES,
        ];

        $galleryRules = [
            'file',
            'mimetypes:'.implode(',', ProductMedia::allMimes()),
            'extensions:'.implode(',', ProductMedia::allExtensions()),
            'max:'.ProductMedia::VIDEO_MAX_KILOBYTES,
        ];

        $this->assertTrue(Validator::make(['file' => $image], ['file' => $imageRules])->passes());
        $this->assertTrue(Validator::make(['file' => $video], ['file' => $galleryRules])->passes());
        $this->assertTrue(Validator::make(['file' => $pdf], ['file' => $galleryRules])->fails());
        $this->assertTrue(Validator::make(['file' => $php], ['file' => $galleryRules])->fails());
        $this->assertTrue(Validator::make(['file' => $video], ['file' => $imageRules])->fails());
    }
}
