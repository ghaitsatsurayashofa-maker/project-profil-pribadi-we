<?php

namespace App\Http\Controllers;

use App\Models\Skill;

class ProfileController extends Controller
{
    public function index()
    {
        $skills = Skill::all();
        return view('home', compact('skills'));
    }

    public function about()
    {
        return view('about');
    }
}