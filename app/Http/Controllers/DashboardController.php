<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function direct() {
        return redirect()->route('home.user');
    }

    public function homeUser() {
        return view('home');
    }

    public function homeAdmin() {
        return view('admin.home');
    }
}
