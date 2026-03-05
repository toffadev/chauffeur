<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Driver;

class HomeController extends Controller
{
    public function index()
    {
        $driver = Driver::find(1);
        return view('client.home', compact('driver'));
    }
}
