<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Manpower;
use App\Models\Service;

class AdminController extends Controller
{
    public function index(){
        $totalqr = Manpower::count();
        $totalservice = Service::where('category', 'Service')->count();
        $totalcore = Service::where('category', 'Core_value')->count();
        return view('dashboard',compact('totalqr','totalservice','totalcore'));
    }
}
