<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResultManagmentController extends Controller
{
    //
    public function index()
    {
        return view('frontend.faculty.result-management');
    }
}
