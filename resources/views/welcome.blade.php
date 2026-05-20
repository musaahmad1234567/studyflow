@extends('layouts.app-landing')

@section('content')

<nav>

    <div class="logo">
        Study<span>Flow</span>
    </div>

    <div class="nav-btn">

        @auth

            <a href="/dashboard" class="btn register">
                Dashboard
            </a>

        @else

            <a href="/login" class="btn login">
                Login
            </a>

            <a href="/register" class="btn register">
                Get Started
            </a>

        @endauth

    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="hero-text">

        <p class="small-text">
            SMART PRODUCTIVITY PLATFORM
        </p>

        <h1>
            Future Of
            <span>Student</span>
            Productivity
        </h1>

        <p>
            StudyFlow helps students manage tasks,
            schedules, reminders, and productivity
            using modern intelligent systems.
        </p>

        <div class="hero-buttons">

            <a href="/register" class="btn register">
                Start Now
            </a>

            <a href="#features" class="btn login">
                Explore
            </a>

        </div>

    </div>

    <div class="hero-image">

        <div class="image-glow"></div>

        <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=1200&auto=format&fit=crop">

    </div>

</section>

<!-- FEATURES -->

<section id="features">

    <div class="section-title">

        <h1>
            Smart Features
        </h1>

        <p>
            Powerful productivity tools for modern students
        </p>

    </div>

    <div class="cards">

        <div class="card">

            <div class="emoji">📚</div>

            <h2>Task Management</h2>

            <p>
                Organize assignments, projects,
                and daily tasks with beautiful
                modern productivity tools.
            </p>

        </div>

        <div class="card">

            <div class="emoji">⏰</div>

            <h2>Smart Reminder</h2>

            <p>
                Never miss important deadlines,
                exams, or schedules anymore.
            </p>

        </div>

        <div class="card">

            <div class="emoji">🚀</div>

            <h2>Productivity Boost</h2>

            <p>
                Improve focus and study performance
                using intelligent systems.
            </p>

        </div>

    </div>

</section>

<!-- DASHBOARD PREVIEW -->

<section>

    <div class="section-title">

        <h1>
            Dashboard Preview
        </h1>

        <p>
            Modern student workspace experience
        </p>

    </div>

    <div class="preview">

        <div class="hero-image">

            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=1200&auto=format&fit=crop">

        </div>

        <div class="preview-box">

            <div class="preview-card">

                <h2>Laravel Final Project</h2>

                <p>Deadline tomorrow • HIGH PRIORITY</p>

            </div>

            <div class="preview-card">

                <h2>Study Schedule</h2>

                <p>Monday • 08:00 AM</p>

            </div>

            <div class="preview-card">

                <h2>Reminder</h2>

                <p>Presentation next week.</p>

            </div>

        </div>

    </div>

</section>

<!-- STATS -->

<section>

    <div class="section-title">

        <h1>
            Why Students Love StudyFlow
        </h1>

    </div>

    <div class="stats">

        <div class="stat-box">

            <h1>10K+</h1>

            <p>Students</p>

        </div>

        <div class="stat-box">

            <h1>95%</h1>

            <p>Productivity</p>

        </div>

        <div class="stat-box">

            <h1>24/7</h1>

            <p>Reminders</p>

        </div>

        <div class="stat-box">

            <h1>100%</h1>

            <p>Modern UI</p>

        </div>

    </div>

</section>

<!-- CTA -->

<section>

    <div class="cta">

        <h1>
            Start Your Productivity Journey
        </h1>

        <p>
            Join modern students using intelligent
            productivity systems to improve study life.
        </p>

        <a href="/register" class="btn register">
            Get Started Now
        </a>

    </div>

</section>

<!-- FOOTER -->

<footer class="footer">

    <div class="footer-container">

        <!-- BRAND -->
        <div class="footer-col">

            <h1 class="footer-logo">
                StudyFlow
            </h1>

            <p class="footer-text">
                Modern productivity platform for students to manage tasks,
                schedules, reminders, and study goals smarter.
            </p>

            <div class="footer-social">

                <div class="social-circle">🔗</div>
                <div class="social-circle">📸</div>
                <div class="social-circle">▶️</div>

            </div>

        </div>

        <!-- PRODUCT -->
        <div class="footer-col">

            <h2>PRODUCT</h2>

            <ul>

                <li>Dashboard</li>
                <li>Tasks</li>
                <li>Schedules</li>
                <li>Reminders</li>

            </ul>

        </div>

        <!-- FEATURES -->
        <div class="footer-col">

            <h2>FEATURES</h2>

            <ul>

                <li>Productivity</li>
                <li>Notifications</li>
                <li>Smart Planning</li>
                <li>Analytics</li>

            </ul>

        </div>

        <!-- COMPANY -->
        <div class="footer-col">

            <h2>COMPANY</h2>

            <ul>

                <li>About</li>
                <li>Careers</li>
                <li>Contact</li>
                <li>Privacy Policy</li>

            </ul>

        </div>

        <!-- NEWSLETTER -->
        <div class="footer-col">

            <h2>NEWSLETTER</h2>

            <p class="footer-text">
                Get updates about productivity and StudyFlow features.
            </p>

            <input
                type="email"
                placeholder="Your email"
                class="footer-input"
            >

            <button class="footer-btn">
                Subscribe
            </button>

        </div>

    </div>

    <!-- BOTTOM -->

    <div class="footer-bottom">

        <p>
            © 2026 StudyFlow. All rights reserved.
        </p>

        <p>
            Built by Musa Ahmad Shiddiq
        </p>

    </div>

</footer>

@endsection