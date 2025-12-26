<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $order = Order::query()->where('user_id', Auth::id())->where('status', 'pending')->first();

        if ($order){
            $carts = Cart::query()->where('order_id', $order->id)->get();
        } else {
            $carts = [];
        }
        return view('cart',['order'=>$order, 'carts'=>$carts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function addCart(Product $product)
    {
        $order = Order::query()
            ->where('user_id', Auth::id())
            ->where('status', 'pending')
            ->firstOrCreate(['user_id' => Auth::id()], ['status' => 'pending']);

        $cart = Cart::query()
            ->where('order_id', $order->id)
            ->where('product_id', $product->id)
            ->firstOrCreate([
                'order_id' => $order->id,
                'product_id' => $product->id,
            ]);

        if($product->count > $cart->count){
            $cart->count+=1;
            $cart->price+=$product->price;
            $cart->save();

            $order->sum+=$product->price;
            $order->save();
            return redirect()->back()->with('success', 'Товар добавлен в корзину');

        }
        return redirect()->back()->with('error', 'Товар не добавлен в корзину');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function decrement(Product $product)
    {
        $order = Order::query()->where('user_id', Auth::id())->where('status', 'pending')->first();
        $carts = Cart::query()->where('order_id', $order->id)->where('product_id', $product->id)->first();

        if($carts->count > 1) {
            $carts->count-=1;
            $carts->price -= $product->price;
            $carts->update();

            $order->sum -= $product->price;
            $order->update();
            return redirect()->back()->with('success', 'Товар удален');
        } else {
            $carts->delete();
            $order->sum -= $product->price;
            $order->update();
            return redirect()->back()->with('success', 'Товар удален');
        }

    }

    public function delete(Product $product){
        $order = Order::query()->where('user_id', Auth::id())->where('status', 'pending')->first();
        $carts = Cart::query()->where('order_id', $order->id)->where('product_id', $product->id)->first();

        $carts->delete();

        $order->sum -= $carts->price;
        $order->update();
        return redirect()->back()->with('success', 'Товар удален');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        //
    }
}
