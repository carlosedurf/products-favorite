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
        return response()->json(['data' => $response->json()]);
    }
}
