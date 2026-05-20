<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\products;

class ProductController extends Controller
{
    public function index(){
        $products = products::orderBy('date', 'desc')->get();
        return view('home', compact('products'));
    }
}
