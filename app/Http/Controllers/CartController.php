<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Product $product)
    {

        session_start();

        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        if (in_array($product->id, $cart)) {
            return redirect()
                ->back()
                ->with('error', 'Product already in cart!');
        }

        $cart[] = $product->id;

        session()->put('cart', $cart);

        return redirect()
            ->back()
            ->with('success', 'Product added to cart!');
    }

    public function getAll()
    {
        $cartItems = collect(session()->get('cart', []));

        $products = [];

        foreach ($cartItems as $id) {
            $product = Product::find($id);
            if ($product) {
                $products[] = $product;
            }
        }

        return view('cart.index', compact('products'));
    }
}
