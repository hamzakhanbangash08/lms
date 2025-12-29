<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    //
    public function index()
    {
        return view('frontend.faculty.notifications-and-Announcements');
    }
}
