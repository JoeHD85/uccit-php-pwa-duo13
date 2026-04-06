<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f172a">
    <title>UCC IT Department PWA</title>
    @PwaHead
    <style>
        :root {
            --primary: #0f172a;
            --secondary: #1d4ed8;
            --accent: #f59e0b;
            --surface: #ffffff;
            --soft: #e2e8f0;
            --background: #f8fafc;
            --text: #0f172a;
            --muted: #475569;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--background);
            color: var(--text);
        }
        a { color: inherit; text-decoration: none; }
        .container {
            width: min(1100px, calc(100% - 2rem));
            margin: 0 auto;
        }
        .hero {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem 0 3rem;
        }
        .hero h1 { margin: 0 0 .5rem; font-size: 2rem; }
        .hero p { margin: 0; max-width: 700px; line-height: 1.6; }
        .top-nav {
            display: flex;
            gap: .75rem;
            flex-wrap: wrap;
            padding: 1rem 0 0;
        }
        .top-nav a {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            padding: .75rem 1rem;
            border-radius: 999px;
            font-size: .95rem;
        }
        .page-section { padding: 2rem 0 5rem; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
        }
        .card {
            background: var(--surface);
            border-radius: 18px;
            padding: 1.25rem;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
            border: 1px solid #e5e7eb;
        }
        .card h3, .card h2 { margin-top: 0; }
        .btn {
            display: inline-block;
            background: var(--secondary);
            color: white;
            padding: .8rem 1rem;
            border-radius: 12px;
            font-weight: bold;
        }
        .btn-outline {
            display: inline-block;
            border: 2px solid var(--secondary);
            color: var(--secondary);
            padding: .7rem 1rem;
            border-radius: 12px;
            font-weight: bold;
        }
        .faculty-card img {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--soft);
            margin-bottom: 1rem;
        }
        .info-row { margin: .35rem 0; color: var(--muted); }
        .course-card .badge {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: .3rem .65rem;
            border-radius: 999px;
            font-size: .8rem;
            margin-bottom: .75rem;
        }
        .social-grid iframe {
            width: 100%;
            min-height: 420px;
            border: none;
            border-radius: 16px;
            background: white;
        }
        .fab {
            position: fixed;
            right: 24px;
            bottom: 24px;
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: var(--accent);
            color: #111827;
            font-size: 1.5rem;
            font-weight: bold;
            box-shadow: 0 12px 25px rgba(0,0,0,.18);
        }
        footer {
            padding: 1rem 0 2rem;
            color: var(--muted);
            text-align: center;
        }
        ul.requirements li { margin-bottom: .75rem; }
        @media (max-width: 600px) {
            .hero h1 { font-size: 1.5rem; }
        }
        
        .social-card {
        display: flex;
         flex-direction: column;
         height: 100%;
        }
        .card-btn {
        margin-top: auto;
        }

    </style>
</head>
<body>
    <header class="hero">
        <div class="container">
            <div style="display: flex; align-items: center; gap: 1px; flex-wrap: wrap;">
    <img src="{{ asset('images/ucc-logo.png') }}" alt="UCC Logo" style="height: 72px; width: auto; border-radius: 12px; background: ; padding: 6px;">
    <h1>UCC IT Department Progressive Web App</h1>
</div>
            <p>Access the Faculty Directory, Browse Courses, Review Admissions Information, Visit Social Media Pages, and Contact the Head of Department Directly from Our Mobile-Friendly Web Application.</p>
            <nav class="top-nav">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('directory') }}">Faculty/Staff Directory</a>
                <a href="{{ route('courses') }}">Courses</a>
                <a href="{{ route('admissions') }}">Admissions</a>
                <a href="{{ route('social-media') }}">Social Media</a>
            </nav>
        </div>
    </header>

    <main class="page-section">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <a class="fab" href="{{ route('email-hod') }}" title="Email HOD">✉</a>

    <footer style="text-align: center; padding: 1.5rem; color: #64748b; font-size: 14px;">
    © 2026 UCC IT Department. Built as a Progressive Web App.
</footer>

    @RegisterServiceWorkerScript
</body>
</html>
