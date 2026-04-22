<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!session()->has('log_in')) return redirect()->route('login');

        $products = \App\Models\products::with('user')->get();
        $users = \App\Models\User::all();
        return view('dashboard', compact('products', 'users'));
    }
}
