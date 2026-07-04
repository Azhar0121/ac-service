<?php

namespace App\Http\Controllers;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()
            ->ordered()
            ->take(6)
            ->get();

        return view('home', compact('services'));
    }    

    public function userDashboard()
    {
        return view('user.dashboard');
    }

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }
}