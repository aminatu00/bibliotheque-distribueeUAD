<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminUgbDashboardController extends Controller
{
   public function index()
{
    return view('adminugb.dashboard');
}

}
