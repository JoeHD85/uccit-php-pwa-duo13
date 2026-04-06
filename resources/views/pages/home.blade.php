@extends('layouts.app')

@section('content')
    <div class="grid">
        <a class="card" href="{{ route('directory') }}">
            <h2>Faculty/Staff Directory</h2>
            <p>View Staff Profiles, Contact Lecturers Directly, and Send Emails Through Here.</p>
        </a>
        <a class="card" href="{{ route('courses') }}">
            <h2>Courses</h2>
            <p>Explore Our IT Courses with Course Overviews, Credits, and Prerequisites.</p>
        </a>
        <a class="card" href="{{ route('admissions') }}">
            <h2>Admissions</h2>
            <p>Explore Our IT Courses with Course Overviews, Credits, and Prerequisites..</p>
        </a>
        <a class="card" href="{{ route('social-media') }}">
            <h2>Social Media</h2>
            <p>Connect with Us Across Our Social Media Platforms..</p>
        </a>
    </div>

    <div class="card" style="margin-top: 1rem;">
        <h2>About This App</h2>
        <p>This Progressive Web App provides students with quick and convenient access to essential IT department resources. 
            From browsing courses and faculty information to reviewing admissions details and connecting on social media, everything is available in one place.
            Designed for ease of use across both desktop and mobile devices, the app can be installed and used like a lightweight mobile application.</p>
        <p>
            <a class="btn" href="{{ route('courses') }}">Start Exploring</a>
        </p>
    </div>
@endsection
