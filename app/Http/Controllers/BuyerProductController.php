<?php

namespace App\Http\Controllers;

use App\Models\Product;

class BuyerProductController extends Controller
{
    public function show(Product $product)
    {
        $product->load('user:id,name,store_name');

        return view('buyer.products.show', compact('product'));
    }
}
