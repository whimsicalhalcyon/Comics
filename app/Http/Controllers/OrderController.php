<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::query()->where('user_id', Auth::id())
            ->where('status', '<>', 'pending')
            ->with('cart')
            ->get();
        return view('order', ['orders' => $orders]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function submitOrder(Request $request)
    {
        $order = Order::query()->where('user_id', Auth::id())->where('status', 'pending')->first();
        $carts = Cart::query()->where('order_id', $order->id)->with('product')->get();

        if(Auth::user()->password == md5($request->password)){
            foreach ($carts as $cart) {
                if ($cart->product_id < $cart->product->id) {
                    $cart->product->count-=$cart->count;
                    $cart->product->update();
                }
            }

            $order->status = 'new';
            $order->update();
            return redirect()->back()->with('message', 'Заказ оформлен');
        }

        return redirect()->back()->with('password', 'Пароль неверный');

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
    public function show()
    {
        $orders = Order::all();
        return view('admin.order.index', ['orders' => $orders]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order, Request $request)
    {
        $order->status='canseled';
        $order->comment=$request->comment;
        $order->update();
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Order $order)
    {
        $order->status='confirmed';
        $order->update();
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Order $order)
    {
        $ord = Order::with('cart.product')->find($order->id);

        if (!$ord) {
            return redirect()->back()->with('error', 'Заказ не найден');
        }

        foreach ($ord->cart as $cart) {
            $cart->product->count -= $cart->count;
            $cart->product->save();
            $cart->delete();
        }

        $order->delete();

        return redirect()->back()->with('success', 'Заказ успешно удалён');
    }
}
