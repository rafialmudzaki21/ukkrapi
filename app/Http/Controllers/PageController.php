<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\MatchRecord;
use App\Models\Gallery;

class PageController extends Controller
{
    public function home()
    {
        $members = Member::latest()->limit(6)->get();
        $matches = MatchRecord::latest()->limit(5)->get();
        $galleries = Gallery::latest()->limit(6)->get();
        
        return view('pages.home', compact('members', 'matches', 'galleries'));
    }

    public function members()
    {
        $members = Member::paginate(12);
        return view('pages.members', compact('members'));
    }

    public function matches()
    {
        $matches = MatchRecord::latest()->paginate(12);
        return view('pages.matches', compact('matches'));
    }

    public function galleries()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('pages.galleries', compact('galleries'));
    }
}
