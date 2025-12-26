<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function welcome(){
        return view('welcome');
    }
    public function registration(){
        return view('registration');
    }
    public function authorization(){
        return view('authorization');
    }
    public function catalogue(){
        $categories = Category::all();
        $products = Product::all();
        return view('catalogue', ['categories' => $categories, 'products' => $products]);
    }
    public function about(){
        $products = Product::query()->orderByDesc('created_at')->limit(5)->get();
        return view('about', ['products' => $products]);
    }
    public function map(){
        return view('map');
    }
    public function more(Product $product){

        return view('more', ['product' => $product]);
    }
}
