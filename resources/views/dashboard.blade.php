<x-app-layout>

<div class="dashboard-page">

    <!-- HERO -->

    <section class="dashboard-hero">

        <div class="hero-left">

            <p class="hero-small">
                SMART PRODUCTIVITY SYSTEM
            </p>

            <h1 class="hero-title">
                Welcome Back,
                <span>{{ Auth::user()->name }}</span>
            </h1>

            <p class="hero-desc">
                Manage your study life with intelligent productivity systems,
                modern workspace tools, smart reminders, and beautiful analytics.
            </p>

        </div>

        <div class="hero-time">

            <div class="time-card">

                <h2 id="clock">
                    00:00
                </h2>

                <p id="date">
                    Tuesday, 19 May 2026
                </p>

            </div>

        </div>

    </section>

    <!-- STATS -->

    <section class="dashboard-stats">

        <div class="dashboard-card blue">

            <div class="card-icon">📚</div>

            <h2>6</h2>

            <p>Total Tasks</p>

        </div>

        <div class="dashboard-card cyan">

            <div class="card-icon">⏰</div>

            <h2>5</h2>

            <p>Schedules</p>

        </div>

        <div class="dashboard-card purple">

            <div class="card-icon">🔔</div>

            <h2>5</h2>

            <p>Reminders</p>

        </div>

        <div class="dashboard-card green">

            <div class="card-icon">✅</div>

            <h2>2</h2>

            <p>Completed</p>

        </div>

    </section>

    <!-- CONTENT -->

    <section class="dashboard-grid">

        <!-- TASK -->

        <div class="dashboard-box">

            <div class="box-header">

                <h3>Task Progress</h3>

                <span>95%</span>

            </div>

            <div class="progress-bar">

                <div class="progress-fill"></div>

            </div>

            <div class="task-item">

                <h4>Laravel Final Project</h4>

                <p>Deadline tomorrow</p>

            </div>

        </div>

        <!-- DEADLINES -->

        <div class="dashboard-box">

            <h3>Upcoming Deadlines</h3>

            <div class="deadline-item">

                <strong>UI/UX Presentation</strong>
                <p>Tomorrow • 09:00 AM</p>

            </div>

            <div class="deadline-item">

                <strong>StudyFlow Deployment</strong>
                <p>Friday • 07:00 PM</p>

            </div>

            <div class="deadline-item">

                <strong>Database Revision</strong>
                <p>Saturday • 11:00 AM</p>

            </div>

        </div>

        <!-- MOTIVATION -->

        <div class="dashboard-box">

            <h3>Daily Motivation</h3>

            <blockquote>
                “Small progress every day creates big results.”
            </blockquote>

        </div>

        <!-- QUICK ACCESS -->

        <div class="dashboard-box">

            <h3>Quick Access</h3>

            <div class="quick-grid">

                <a href="/tasks" class="quick-btn">
                    📚 Tasks
                </a>

                <a href="/schedules" class="quick-btn">
                    ⏰ Schedules
                </a>

                <a href="/reminders" class="quick-btn">
                    🔔 Reminders
                </a>

                <a href="#" class="quick-btn">
                    📊 Analytics
                </a>

            </div>

        </div>

    </section>

</div>

<script>

function updateClock() {

    const now = new Date();

    document.getElementById('clock').innerHTML =
        now.toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });

    document.getElementById('date').innerHTML =
        now.toDateString();

}

setInterval(updateClock, 1000);

updateClock();

</script>

</x-app-layout>