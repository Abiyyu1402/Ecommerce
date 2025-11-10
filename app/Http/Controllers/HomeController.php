<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = $this->allProducts();

        return view('home', compact('products'));
    }

    /**
     * Show the 'Man' product page.
     */
    public function man()
    {
        // For now reuse all products; in a real app you'd filter by gender/category
        $products = $this->allProducts();

        return view('man', compact('products'));
    }

    /**
     * Return the sample products array.
     */
    protected function allProducts()
    {
        return [
            [
                'id' => 1,
                'name' => 'Sepatu Futsal Predator League Indoor',
                'price' => 1200000,
                'image' => 'sepatu1.jpg',
                'category' => 'shoes'
            ],
            [
                'id' => 2,
                'name' => 'Predator Pro Firm Ground Boots',
                'price' => 2000000,
                'image' => 'sepatu2.png',
                'category' => 'shoes'
            ],
            [
                'id' => 3,
                'name' => 'Sepatu Response Runner',
                'price' => 750000,
                'image' => 'sepatu3.png',
                'category' => 'shoes'
            ],
            [
                'id' => 4,
                'name' => 'Top Sala Competition 2 Indoor Boots',
                'price' => 950000,
                'image' => 'sepatu4.png',
                'category' => 'shoes'
            ],
             [
                'id' => 5,
                'name' => 'SEPATU ADIDAS 20th CENTURY FOX HOME ALONE GRAND COURT',
                'price' => 1100000,
                'image' => 'sepatu5.png',
                'category' => 'shoes'
             ],
             [
                'id' => 6,
                'name' => 'Top Sala Competition 2 Indoor Boots',
                'price' => 950000,
                'image' => 'sepatu4.png',
                'category' => 'shoes'
                ],
                [
                'id' => 7,
                'name' => 'Top Sala Competition 2 Indoor Boots',
                'price' => 950000,
                'image' => 'sepatu4.png',
                'category' => 'shoes'
                ],
                 [
                'id' => 8,
                'name' => 'Top Sala Competition 2 Indoor Boots',
                'price' => 950000,
                'image' => 'sepatu4.png',
                'category' => 'shoes'
            ]
        ];
    }
}