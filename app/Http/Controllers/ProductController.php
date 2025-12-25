<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('products.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('products.show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        return view('products.edit');
    }
}
