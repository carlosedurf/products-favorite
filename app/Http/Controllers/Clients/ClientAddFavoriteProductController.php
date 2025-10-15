<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class ClientAddFavoriteProductController extends Controller
{
    public function __invoke(int $productId)
    {
        $response = Http::get('https://fakestoreapi.com/products/' . $productId);
        $response->failed();
        $result = $response->json();
        $user = auth()->user();
        if ($user->favorite()->where('product_id', $productId)->exists()) {
            return response()->json(['message' => 'Favorite product already exists'], Response::HTTP_BAD_REQUEST);
        }
        $user->favorite()->create(['product_id' => $productId]);
        return response()->json(['data' => [
            'id' => $result['id'],
            'title' => $result['title'],
            'image' => $result['image'],
            'price' => $result['price'],
            'review' => $result['rating']['rate'],
        ]]);
    }
}
