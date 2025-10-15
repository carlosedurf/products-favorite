<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ProductListController extends Controller
{
    public function __invoke()
    {
        $response = Http::get('https://fakestoreapi.com/products');
        $response->failed();
        $result = collect($response->json())->map(function ($item) {
            return [
                'id' => $item['id'],
                'title' => $item['title'],
                'image' => $item['image'],
                'price' => $item['price'],
                'review' => $item['rating']['rate'],
            ];
        });
        return response()->json(['data' => $result->toArray()]);
    }
}
