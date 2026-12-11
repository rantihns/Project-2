<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Speaker;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSpeakers = Speaker::count();
        $totalArticles = Article::count();
        $totalGalleries = Gallery::count();
        $totalProfiles = CompanyProfile::count();
        $latestSpeakers = Speaker::latest()->take(5)->get();
        $latestArticles = Article::latest()->take(3)->get();

        return view('admin.dashboard', compact(
            'totalSpeakers',
            'totalArticles',
            'totalGalleries',
            'totalProfiles',
            'latestSpeakers',
            'latestArticles'
        ));
    }
}