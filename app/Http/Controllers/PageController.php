<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\FacultyMember;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function directory()
    {
        $facultyMembers = FacultyMember::orderBy('name')->get();

        return view('pages.directory', compact('facultyMembers'));
    }

    public function courses()
    {
        $courses = Course::orderBy('code')->get();

        return view('pages.courses', compact('courses'));
    }

    public function admissions()
    {
        return view('pages.admissions');
    }

    public function socialMedia()
    {
        return view('pages.social-media');
    }

    public function emailHod()
    {
        return redirect()->away('mailto:ithod@ucc.edu.jm?subject=IT%20Department%20Enquiry');
    }
}
