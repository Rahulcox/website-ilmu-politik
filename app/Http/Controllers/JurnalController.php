<?php
// app/Http/Controllers/JurnalController.php

namespace App\Http\Controllers;

class JurnalController extends Controller
{
    public function index()
    {
        return view('journals');
    }
}

