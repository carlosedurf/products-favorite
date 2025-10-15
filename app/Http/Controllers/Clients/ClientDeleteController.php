<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;

class ClientDeleteController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        $user->delete();
        return response()->noContent();
    }
}
