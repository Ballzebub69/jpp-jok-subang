<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function products()
    {
        return [
            [
                'slug' => 'jok-motor-01',
                'name' => 'Jok Motor 01',
                'category' => 'Jok Custom',
                'description' => 'Informasi produk akan ditambahkan.',
                'image' => 'jok-01.jpg',
                'price' => null,
            ],
            [
                'slug' => 'jok-motor-02',
                'name' => 'Jok Motor 02',
                'category' => 'Jok Racing',
                'description' => 'Informasi produk akan ditambahkan.',
                'image' => 'jok-02.jpg',
                'price' => null,
            ],
            [
                'slug' => 'jok-motor-03',
                'name' => 'Jok Motor 03',
                'category' => 'Jok Custom',
                'description' => 'Informasi produk akan ditambahkan.',
                'image' => 'jok-03.jpg',
                'price' => null,
            ],
            [
                'slug' => 'jok-motor-04',
                'name' => 'Jok Motor 04',
                'category' => 'Jok Racing',
                'description' => 'Informasi produk akan ditambahkan.',
                'image' => 'jok-04.jpg',
                'price' => null,
            ],
            [
                'slug' => 'jok-motor-05',
                'name' => 'Jok Motor 05',
                'category' => 'Jok Custom',
                'description' => 'Informasi produk akan ditambahkan.',
                'image' => 'jok-05.jpg',
                'price' => null,
            ],
            [
                'slug' => 'jok-motor-06',
                'name' => 'Jok Motor 06',
                'category' => 'Jok Racing',
                'description' => 'Informasi produk akan ditambahkan.',
                'image' => 'jok-06.jpg',
                'price' => null,
            ],
        ];
    }

    public function index(Request $request)
    {
        $allProducts = $this->products();

        // Mengambil kata pencarian.
        $search = trim($request->query('search', ''));

        // Mengambil kategori yang dipilih.
        $category = $request->query('category', '');

        // Menyaring produk berdasarkan pencarian dan kategori.
        $products = collect($allProducts)
            ->filter(function ($product) use ($search, $category) {

                $matchesSearch = $search === ''
                    || str_contains(
                        strtolower($product['name']),
                        strtolower($search)
                    );

                $matchesCategory = $category === ''
                    || $product['category'] === $category;

                return $matchesSearch && $matchesCategory;
            })
            ->values();

        // Mengambil kategori secara otomatis.
        $categories = collect($allProducts)
            ->pluck('category')
            ->unique()
            ->values();

        return view('catalog.index', compact(
            'products',
            'categories',
            'search',
            'category'
        ));
    }

    public function show($slug)
    {
        $products = $this->products();

        $product = collect($products)
            ->firstWhere('slug', $slug);

        if (!$product) {
            abort(404);
        }

        return view('catalog.show', compact('product'));
    }
}