<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ScientificApparatus;
use App\Models\Medicine;
use App\Models\EducationalActivity;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        // Add some statistics for the homepage
        $stats = [
            'totalEquipment' => ScientificApparatus::count(),
            'totalMedicines' => Medicine::count(),
            'upcomingActivities' => EducationalActivity::where('date_time', '>', now())->count(),
            'activeUsers' => User::count(),
        ];

        $recentActivities = EducationalActivity::where('date_time', '>', now())
            ->orderBy('date_time')
            ->take(3)
            ->get();

        return view('home', compact('stats', 'recentActivities'));
    }

    /**
     * Show admin dashboard.
     */
    public function adminDashboard()
    {
        $stats = [
            'totalEquipment' => ScientificApparatus::count(),
            'totalMedicines' => Medicine::count(),
            'upcomingActivities' => EducationalActivity::where('date_time', '>', now())->count(),
            'totalUsers' => User::count(),
            'adminUsers' => User::where('user_type', 'admin')->count(),
            'clientUsers' => User::where('user_type', 'client')->count(),
        ];

        $recentEquipment = ScientificApparatus::latest()->take(5)->get();
        $recentMedicines = Medicine::latest()->take(5)->get();
        $upcomingActivities = EducationalActivity::where('date_time', '>', now())
            ->orderBy('date_time')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentEquipment', 'recentMedicines', 'upcomingActivities'));
    }

    /**
     * Show about page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Show contact page.
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission.
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        // Here you can handle the contact form submission
        // For now, just redirect back with success message
        return back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }

    /**
     * Store feedback.
     */
    public function storeFeedback(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'message' => 'required',
        ]);

        // Store feedback logic here
        return back()->with('success', 'Thank you for your feedback!');
    }
}