<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Campaign1Controller extends Controller
{
    public function index(request $request)
    {
        return view('web-views.campaign.c1.index');
    }
}
