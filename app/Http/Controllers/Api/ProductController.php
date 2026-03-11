<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(5);

        return ProductResource::make(
            true,
            'List Data Products',
            $products
        );
    }
}
