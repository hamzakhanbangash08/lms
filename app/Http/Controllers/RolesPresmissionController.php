<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RolesPresmissionController extends Controller
{
    public function index()
    {
        return view('frontend.admin.roles-permissions');
    }
}
