<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    function HomePage()
    {
        //  return "This is home page";
        return Inertia::render('HomePage');
    }

}
