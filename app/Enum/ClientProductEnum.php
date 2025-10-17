<?php

namespace App\Enum;

enum ClientProductEnum: string
{
    case PRODUCT = 'product';
    case FAVORITE = 'favorite';
    case FAVORITES = 'favorites';
    case WISHLIST = 'wishlist';
    case USER = 'user';
}
