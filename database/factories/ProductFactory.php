<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $kebayaNames = [
            'Kebaya Modern', 'Kebaya Bali', 'Kebaya Klasik', 'Kebaya Encim', 'Kebaya Jawa',
            'Kebaya Modern Brokat', 'Kebaya Wisuda Elegant', 'Kebaya Pengantin Mewah',
            'Kebaya Sunda Cantik', 'Kebaya Modern Payet', 'Kebaya Tradisional Bordir',
            'Kebaya Bali Modern', 'Kebaya Jawa Klasik', 'Kebaya Encim Elegan',
            'Kebaya Wisuda Muda', 'Kebaya Pengantin Royal', 'Kebaya Modern Sifon',
            'Kebaya Tradisional Sutra', 'Kebaya Bali Gold', 'Kebaya Jawa Vintage'
        ];

        $materials = ['Brokat', 'Sutra', 'Sifon', 'Katun', 'Linen', 'Viscose', 'Rayon', 'Organza'];
        $colors = ['Merah', 'Biru', 'Hijau', 'Ungu', 'Pink', 'Emas', 'Perak', 'Hitam', 'Putih', 'Krem'];

        $name = $this->faker->randomElement($kebayaNames) . ' ' . $this->faker->randomElement($colors) . ' ' . $this->faker->randomElement($materials);

        // Get category IDs dengan safety check
        $categoryIds = Category::pluck('id')->toArray();
        
        // Jika tidak ada kategori, buat kategori default terlebih dahulu
        if (empty($categoryIds)) {
            $category = Category::create([
                'name' => 'Kebaya Umum',
                'slug' => 'kebaya-umum'
            ]);
            $categoryIds = [$category->id];
        }

        $imageUrls = [
            'https://i.etsystatic.com/33501502/r/il/ffc038/5335945196/il_300x300.5335945196_l1e4.jpg',
            'https://i.etsystatic.com/33501502/r/il/0cfe97/6022762274/il_300x300.6022762274_t2hr.jpg',
            'https://i.etsystatic.com/47130557/r/il/eb71d8/5519252049/il_1588xN.5519252049_hm8x.jpg',
            'https://i.etsystatic.com/47130557/r/il/865d53/5519716265/il_fullxfull.5519716265_tw6w.jpg',
            'https://i.etsystatic.com/47130557/r/il/fdfa20/5519252055/il_1588xN.5519252055_orex.jpg',
            'https://i.etsystatic.com/33501502/r/il/ab7031/5509114083/il_1080xN.5509114083_88zr.jpg',
            'https://i.etsystatic.com/47130557/r/il/cdaa4c/5534745766/il_fullxfull.5534745766_frz3.jpg',
            'https://i.etsystatic.com/33501502/r/il/497b99/4780796526/il_794xN.4780796526_h4hi.jpg',
            'https://i.etsystatic.com/47130557/r/il/cdaa4c/5534745766/il_fullxfull.5534745766_frz3.jpg',
        ];

        return [
            'name' => $name,
            'price' => $this->faker->numberBetween(200000, 800000),
            'image' => $this->faker->randomElement($imageUrls),
            'category_id' => $this->faker->randomElement($categoryIds),
            'description' => $this->faker->paragraph(5),
            'stock' => $this->faker->numberBetween(2, 20),
            'is_available' => $this->faker->boolean(90),
        ];
    }
}