<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $grandTotal = $items->sum(function ($item) {
            return $item->product ? ($item->product->price * $item->quantity) : 0;
        });

        return view('cart.index', compact('items', 'grandTotal'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $quantity = (int) $request->input('quantity', 1);
        $product = Product::findOrFail($request->product_id);

        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        $currentInCart = $cartItem ? $cartItem->quantity : 0;

        if ($currentInCart + $quantity > $product->quantity) {
            return redirect()->route('user.cart.index')->withErrors([
                'quantity' => "Stoc insuficient (disponibil: {$product->quantity})."
            ]);
        }

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('user.cart.index')->with('success', 'Produsul a fost adăugat în coș.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = Cart::with('product')->findOrFail($id);

        if ($cartItem->user_id != auth()->id()) {
            abort(403);
        }

        if ($cartItem->product && $request->quantity > $cartItem->product->quantity) {
            return redirect()->route('user.cart.index')->withErrors([
                'quantity' => "Stoc insuficient (disponibil: {$cartItem->product->quantity})."
            ]);
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return redirect()->route('user.cart.index')->with('success', 'Cantitatea a fost actualizată.');
    }

    public function remove($id)
    {
        $cartItem = Cart::findOrFail($id);

        if ($cartItem->user_id != auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->route('user.cart.index')->with('success', 'Produsul a fost șters din coș.');
    }

    public function clear()
    {
        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('user.cart.index')->with('success', 'Coșul a fost golit.');
    }
}