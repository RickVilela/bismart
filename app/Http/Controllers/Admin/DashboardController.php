<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BiModel;
use App\Models\Testimonial;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalModels'       => BiModel::count(),
            'totalTestimonials' => Testimonial::count(),
            'totalContacts'     => Contact::count(),
            'newContacts'       => Contact::where('created_at', '>=', now()->subDays(7))->count(),
            'latestContacts'    => Contact::latest()->take(5)->get(),
            'latestModels'      => BiModel::latest()->take(5)->get(),
        ]);
    }
}
