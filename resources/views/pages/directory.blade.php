@extends('layouts.app')

@section('content')
    <div class="card" style="margin-bottom: 1rem;">
        <h2>Faculty/Staff Directory</h2>
        <p>Students can tap a number to call or tap an email address to compose an email immediately.</p>
    </div>

    <div class="grid">
        @foreach ($facultyMembers as $member)
            <div class="card faculty-card">
                <img src="{{ asset($member->photo ?: 'images/faculty/placeholder.png') }}" alt="{{ $member->name }}">
                <h3>{{ $member->name }}</h3>
                <div class="info-row"><strong>{{ $member->title }}</strong></div>
                <div class="info-row">Phone: <a href="tel:{{ preg_replace('/\D+/', '', $member->phone) }}">{{ $member->phone }}</a></div>
                <div class="info-row">Email: <a href="mailto:{{ $member->email }}">{{ $member->email }}</a></div>
            </div>
        @endforeach
    </div>
@endsection
