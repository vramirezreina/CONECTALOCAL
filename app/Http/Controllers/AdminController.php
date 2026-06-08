<?php

namespace App\Http\Controllers;

use App\Models\LocalService;
use App\Models\Review;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'users' => User::with('roles')->latest()->get(),
            'servicesCount' => LocalService::count(),
            'requestsCount' => ServiceRequest::count(),
            'reviewsCount' => Review::count(),
        ]);
    }
}
