<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::all();
        return view('skills.index', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Skill::create($request->all());

        return redirect()->back();
    }

    public function destroy($id)
    {
        Skill::findOrFail($id)->delete();
        return redirect()->back();
    }
}