<?php

namespace App\Http\Controllers;

use App\Models\AlumniConvocation;
use App\Models\AlumniInfo;
use App\Models\AlumniInfoModified;
use App\Models\AlumniJobDetail;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function db(Request $request)
    {
        //  $alumnis =  AlumniInfoModified::with('jobs')->take(6)->orderBy('id','desc')->get();
        return view('banner');

       
    }

    


    public function index()
    {       
        return view('dashboard');
    }
}
