<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AttendanceReportController extends Controller
{
    //
    public function index()
    {
        return view('frontend.faculty.attendance-reports');
    }
}
