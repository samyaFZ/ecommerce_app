<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Create categories
        $categories = [
            'Handcrafted Jewelry' => 'Beautiful handmade jewelry pieces',
            'Wooden Crafts' => 'Unique wooden items and carvings',
            'Textile Arts' => 'Handwoven textiles and fabrics',
            'Ceramics' => 'Pottery and ceramic creations',
            'Leather Goods' => 'Handcrafted leather products',
            'Glass Art' => 'Stunning glasswork and blown glass creations',
            'Metalwork' => 'Forged metal items and sculptures',
            'Paper Crafts' => 'Handmade paper products and origami',
            'Baskets' => 'Handwoven baskets and storage solutions',
            'Candles' => 'Scented and decorative candles',
            'Soap' => 'Natural handmade soaps and bath products',
        ];

        $categoryObjects = [];
        foreach ($categories as $name => $description) {
            $category = new Category();
            $category->setName($name);
            $category->setDescription($description);
            $manager->persist($category);
            $categoryObjects[] = $category;
        }

        // Create products
        $products = [
            [
                'name' => 'Silver Moon Necklace',
                'description' => 'A delicate silver necklace with a moon pendant, handcrafted with care.',
                'price' => 45.99,
                'stock' => 10,
                'category' => 0,
                'image' => 'jewelry1.svg',
            ],
            [
                'name' => 'Oak Wood Bowl',
                'description' => 'Beautiful hand-carved oak wood bowl, perfect for serving or decoration.',
                'price' => 32.50,
                'stock' => 5,
                'category' => 1,
                'image' => 'wood1.svg',
            ],
            [
                'name' => 'Handwoven Scarf',
                'description' => 'Soft wool scarf handwoven with traditional patterns.',
                'price' => 28.75,
                'stock' => 15,
                'category' => 2,
                'image' => 'textile1.svg',
            ],
            [
                'name' => 'Ceramic Vase',
                'description' => 'Elegant ceramic vase with blue glaze, handmade by local artisans.',
                'price' => 55.00,
                'stock' => 8,
                'category' => 3,
                'image' => 'ceramic1.svg',
            ],
            [
                'name' => 'Leather Wallet',
                'description' => 'Genuine leather wallet with multiple compartments, handcrafted.',
                'price' => 39.99,
                'stock' => 12,
                'category' => 4,
                'image' => 'leather1.svg',
            ],
            [
                'name' => 'Gold Earrings',
                'description' => 'Elegant gold-plated earrings with crystal accents.',
                'price' => 25.50,
                'stock' => 20,
                'category' => 0,
                'image' => 'jewelry2.svg',
            ],
            [
                'name' => 'Wooden Cutting Board',
                'description' => 'Large wooden cutting board made from sustainable bamboo.',
                'price' => 42.00,
                'stock' => 6,
                'category' => 1,
                'image' => 'wood2.svg',
            ],
            [
                'name' => 'Embroidered Table Runner',
                'description' => 'Beautifully embroidered table runner with floral patterns.',
                'price' => 35.25,
                'stock' => 9,
                'category' => 2,
                'image' => 'textile2.svg',
            ],
            [
                'name' => 'Clay Mug Set',
                'description' => 'Set of 4 hand-thrown clay mugs with unique glazes.',
                'price' => 48.75,
                'stock' => 7,
                'category' => 3,
                'image' => 'ceramic2.svg',
            ],
            [
                'name' => 'Leather Belt',
                'description' => 'Handcrafted leather belt with brass buckle.',
                'price' => 52.99,
                'stock' => 11,
                'category' => 4,
                'image' => 'leather2.svg',
            ],
            [
                'name' => 'Pearl Bracelet',
                'description' => 'Delicate pearl bracelet on a silver chain.',
                'price' => 38.50,
                'stock' => 14,
                'category' => 0,
                'image' => 'jewelry3.svg',
            ],
            [
                'name' => 'Wooden Coasters Set',
                'description' => 'Set of 6 wooden coasters with cork backing.',
                'price' => 22.99,
                'stock' => 18,
                'category' => 1,
                'image' => 'wood3.svg',
            ],
            [
                'name' => 'Handmade Ceramic Bowl',
                'description' => 'Beautiful handmade ceramic bowl with intricate patterns.',
                'price' => 65.00,
                'stock' => 4,
                'category' => 3,
                'image' => 'ceramic3.svg',
            ],
            [
                'name' => 'Blown Glass Vase',
                'description' => 'Elegant blown glass vase with vibrant colors.',
                'price' => 75.00,
                'stock' => 6,
                'category' => 5,
                'image' => 'glass1.svg',
            ],
            [
                'name' => 'Iron Wall Sculpture',
                'description' => 'Forged iron wall sculpture with abstract design.',
                'price' => 120.00,
                'stock' => 3,
                'category' => 6,
                'image' => 'metal1.svg',
            ],
            [
                'name' => 'Origami Crane Set',
                'description' => 'Set of 10 handmade origami cranes.',
                'price' => 15.00,
                'stock' => 25,
                'category' => 7,
                'image' => 'paper1.svg',
            ],
            [
                'name' => 'Wicker Basket',
                'description' => 'Large wicker basket for storage or decoration.',
                'price' => 40.00,
                'stock' => 10,
                'category' => 8,
                'image' => 'basket1.svg',
            ],
            [
                'name' => 'Lavender Scented Candle',
                'description' => 'Soy wax candle with lavender essential oil.',
                'price' => 18.00,
                'stock' => 15,
                'category' => 9,
                'image' => 'candle1.svg',
            ],
            [
                'name' => 'Oatmeal Soap Bar',
                'description' => 'Natural oatmeal soap bar for gentle cleansing.',
                'price' => 8.50,
                'stock' => 30,
                'category' => 10,
                'image' => 'soap1.svg',
            ],
        ];

        foreach ($products as $productData) {
            $product = new Product();
            $product->setName($productData['name']);
            $product->setDescription($productData['description']);
            $product->setPrice($productData['price']);
            $product->setStock($productData['stock']);
            $product->setCategory($categoryObjects[$productData['category']]);
            $manager->persist($product);
        }

        $manager->flush();
    }
}
