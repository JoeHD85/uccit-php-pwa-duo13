@extends('layouts.app')

@section('content')
    <div class="card" style="margin-bottom: 1rem;">
        <h2>Courses</h2>
        <p>Browse the IT courses offered by the department and view key details such as course descriptions, credits, and prerequisites.</p>
    </div>

    <div class="grid">
        @foreach ($courses as $course)
            <div class="card course-card">
                <div class="badge">{{ $course->code }}</div>
                <h3>{{ $course->name }}</h3>
                <p><strong>Credits:</strong> {{ $course->credits }}</p>
                <p><strong>Prerequisites:</strong> {{ $course->prerequisites ?: 'None' }}</p>
                <p>{{ $course->description }}</p>
            </div>
        @endforeach
    </div>
@endsection
