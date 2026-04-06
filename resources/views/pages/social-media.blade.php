@extends('layouts.app')

@section('content')
    <div class="card" style="margin-bottom: 1rem;">
        <h2>Social Media</h2>
        <p>Explore and stay connected with us on our social media platforms below.</p>
    </div>

    <div class="grid social-grid">
        <div class="card">
            <h3>Facebook</h3>
            <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fuccjamaica&tabs=timeline&width=500&height=420&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId"></iframe>
            <p><a class="btn-outline" href="https://www.facebook.com/uccjamaica" target="_blank" rel="noopener noreferrer">Open Facebook</a></p>
        </div>
        <div class="card">
            <h3>Instagram</h3>
            <iframe src="https://www.instagram.com/uccjamaica/embed"></iframe>
            <p><a class="btn-outline" href="https://www.instagram.com/uccjamaica/" target="_blank" rel="noopener noreferrer">Open Instagram</a></p>
        </div>

    <div class="card social-card">
        <h3>X / Twitter</h3>

        <p style="font-size: 14px; color: #475569;">
        Preview Unavailable – Click Image to view our Twitter Account
        </p>

        <a href="https://x.com/uccjamaica" target="_blank">
        <img src="{{ asset('images/UCCtwitter.png') }}" 
             alt="UCC Twitter Preview" 
             style="width: 100%; border-radius: 18px;">
    </a>

    <div class="card-btn" style="margin-top: 89px;">
        <a class="btn-outline" href="https://x.com/uccjamaica" target="_blank">
            Open X
        </a>
    </div>
</div>
    </div>
@endsection
