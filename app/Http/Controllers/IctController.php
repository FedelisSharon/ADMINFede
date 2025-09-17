<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IctController extends Controller
{
    //
    public function login()
    {
        return view('ict.login');
    }
}
