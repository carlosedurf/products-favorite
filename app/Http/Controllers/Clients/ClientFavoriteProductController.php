<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class ClientFavoriteProductController extends Controller
{
    public function __invoke()
    {
        $result = [];
        $user = auth()->user();
        $products = $user->favorite()->get();
        foreach ($products as $product) {
            $response = Http::get('https://fakestoreapi.com/products/' . $product->product_id);
            $result[] = [
                'id' => $response->json('id'),
                'title' => $response->json('title'),
                'price' => $response->json('price'),
                'image' => $response->json('image'),
                'review' => $response->json('rating.rate'),
            ];
        }
        return response()->json(['data' => $result]);
    }
}
