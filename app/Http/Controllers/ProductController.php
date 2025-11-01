<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Categories;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        #$products = Product::all();
        #return view('products.index', compact('products'));


         
        $categories = Categories::all(); 
 
        
        $defaultCategory = Categories::where('name', 'Smartphones')->first(); 
 
         
        $categoryId = $defaultCategory ? $defaultCategory->id : ($categories->first()->id ?? 
null); 
 
         
        $products = Product::where('category_id', $categoryId)->paginate(12); 
 
        return view('products.index', compact('categories', 'products', 'categoryId')); 
    } 
 
     
    public function byCategory($slug) 
    { 
        $categories = Categories::all(); 
 
        
        $selectedCategory = Categories::where('slug', $slug)->firstOrFail(); 
 
        
        $products = Product::where('category_id', $selectedCategory->id)->paginate(12); 
 
        return view('products.index', [ 
            'categories' => $categories, 
            'products' => $products, 
            'categoryId' => $selectedCategory->id 
        ]); 
    } 


    public function create() {
        return view('products.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }


    public function showByCategory($slug){
        $categories = Categories::where('slug',$slug)->firstOrFail();
        $products = $categories->products;

        return view('products.by-categories',compact('categories','products'));
    }
}