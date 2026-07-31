<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {

        Product::create([
            'name' => 'Cozy Sofa',
            'category' => 'Living Room',
            'color' => 'black',
            'image' => 'cozy sofa.jpg',
            'images' => [
                'cozy sofa.jpg',
                'loveseat sofa.jpg',
                'luxury sofa.jpg',
                'luxury sofa1.jpg'
            ],
            'price' => 499,
            'old_price' => 599,
            'rating' => 4.8,
            'reviews' => 124,
            'description' => 'A comfortable modern sofa designed to bring style and relaxation to your living room.'
        ]);

        Product::create([
            'name' => 'Table Lamp',
            'category' => 'Lighting',
            'color' => 'white',
            'image' => 'table lamp.jpg',
            'images' => [
                'table lamp.jpg',
                'table lamp (2).jpg',
                'table lamp (3).jpg'
            ],
            'price' => 89,
            'old_price' => 120,
            'rating' => 4.7,
            'reviews' => 56,
            'description' => 'Elegant table lamp with a modern design suitable for bedroom and office spaces.'
        ]);

        Product::create([
            'name' => 'White Drawer Unit',
            'category' => 'Bedroom',
            'color' => 'white',
            'image' => 'white drawer unit.jpg',
            'images' => [
                'white drawer unit.jpg'
            ],
            'price' => 299,
            'old_price' => 399,
            'rating' => 4.6,
            'reviews' => 78,
            'description' => 'Minimal white drawer unit that provides storage while matching modern interiors.'
        ]);

        Product::create([
            'name' => 'Loveseat Sofa',
            'category' => 'Living Room',
            'color' => 'grey',
            'image' => 'loveseat sofa.jpg',
            'images' => [
                'loveseat sofa.jpg',
                'loveseat sofa1.jpg',
                'loveseat sofa2.jpg'
            ],
            'price' => 599,
            'old_price' => 699,
            'rating' => 4.8,
            'reviews' => 98,
            'description' => 'Compact and stylish loveseat sofa perfect for modern living rooms.'
        ]);

        Product::create([
            'name' => 'Luxury Sofa',
            'category' => 'Living Room',
            'color' => 'black',
            'image' => 'luxury sofa.jpg',
            'images' => [
                'luxury sofa.jpg',
                'luxury sofa1.jpg',
                'luxury sofa2.jpg'
            ],
            'price' => 799,
            'old_price' => 899,
            'rating' => 5.0,
            'reviews' => 45,
            'description' => 'Premium luxury sofa designed with comfort and elegance.'
        ]);

        Product::create([
            'name' => 'Modern Table',
            'category' => 'Furniture',
            'color' => 'beige',
            'image' => 'TABLE.jpg',
            'images' => [
                'TABLE.jpg',
                'TABLE1.jpg',
                'TABLE2.jpg'
            ],
            'price' => 249,
            'old_price' => 299,
            'rating' => 4.7,
            'reviews' => 65,
            'description' => 'Modern table with a clean design suitable for contemporary interiors.'
        ]);

        Product::create([
            'name' => 'Decorative Lamp',
            'category' => 'Lighting',
            'color' => 'black',
            'image' => 'LAMP.jpg',
            'images' => [
                'LAMP.jpg',
                'table lamp.jpg'
            ],
            'price' => 120,
            'old_price' => 160,
            'rating' => 4.6,
            'reviews' => 42,
            'description' => 'Stylish lighting solution for your home decoration.'
        ]);

        Product::create([
            'name' => 'Bamboo Basket',
            'category' => 'Furniture',
            'color' => 'beige',
            'image' => 'bamboo basket.jpg',
            'images' => [
                'bamboo basket.jpg'
            ],
            'price' => 49,
            'old_price' => 70,
            'rating' => 4.5,
            'reviews' => 30,
            'description' => 'Natural bamboo basket for storage and decoration.'
        ]);

    }
}