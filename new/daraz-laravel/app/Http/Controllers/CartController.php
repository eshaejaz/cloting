<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart  = session('cart', []);
        $total = collect($cart)->sum(fn ($i) => ($i['price'] ?? 0) * ($i['qty'] ?? 1));
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
{
    $id  = (int) $request->input('id') ?: (int) $request->input('product_id');
    $qty = max(1, (int) $request->input('qty', 1));

    // Demo: agar products DB nahi hai to minimal payload se kaam chalao
    $title = $request->input('title', 'Product '.$id);
    $price = (int) $request->input('price', 0);
    $image = $request->input('image', '');

    $cart = session('cart', []);
    if (!isset($cart[$id])) {
        $cart[$id] = ['id'=>$id,'title'=>$title,'price'=>$price,'image'=>$image,'qty'=>0];
    }
    $cart[$id]['qty'] += $qty;

    session(['cart' => $cart]);

    $summary = [
        'count' => array_sum(array_column($cart, 'qty')),
        'total' => array_sum(array_map(fn($i)=>($i['price']??0)*($i['qty']??1), $cart)),
        'items' => array_values($cart),
    ];

    if ($request->expectsJson()) {
        return response()->json($summary);
    }
    return back()->with('success', 'Added to cart');
}

public function buyNow(Request $request)
{
    $this->add($request);
    return redirect()->route('cart.index')->with('success', 'Item added. Proceed to checkout.');
}


}
