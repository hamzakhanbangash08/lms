<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DiscussionController extends Controller
{
    //
    function index()
    {
        return view('frontend.faculty.faculty-forum');
    }
}
