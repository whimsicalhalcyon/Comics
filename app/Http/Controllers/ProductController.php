<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        $users = User::all();
        return view('admin.product.index', ['products' => $products, 'users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.product.create', ['categories'=> $categories]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $path='';
        $product = new Product();
        $product->name=$request->name;
        $product->price=$request->price;
        $product->count=$request->count;
        $product->publisher=$request->publisher;
        $product->antagonist=$request->antagonist;
        $product->category_id=$request->category_id;

        if($request->file('img')){
            $path = $request->file('img')->store('/public/img');
        }
        $product->img='/storage/'.$path;
        $product->save();
        return redirect()->route('admin.product.index'  );
        //dd($request);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.product.edit', ['product' => $product, 'categories' => $categories]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $product->name=$request->name;
        $product->price=$request->price;
        $product->count=$request->count;
        $product->publisher=$request->publisher;
        $product->antagonist=$request->antagonist;
        $product->category_id=$request->category_id;
        $product->update();
        return redirect()->route('admin.product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.product.index');
    }

    public function sorted(Request $request){
        $query = Product::query();
        if($request->category_id && $request->category_id !== 0){
            $query = $query->where('category_id', $request->category_id);
        }
        $products = $query->paginate()->appends($request->query());
        $categories = Category::all();
        return view('catalogue', ['products' => $products, 'categories' => $categories]);
    }
}
