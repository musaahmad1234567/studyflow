<nav x-data="{ open: false }"
    class="bg-white border-b border-gray-100 sticky top-0 z-50 shadow-sm">

    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex justify-between items-center h-20">

            <!-- LEFT -->
            <div class="flex items-center gap-12">

                <!-- LOGO -->
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-4">

                    <div
                        class="w-12 h-12 rounded-2xl bg-gradient-to-r from-blue-500 to-cyan-400 flex items-center justify-center text-white font-bold text-xl shadow-lg">

                        S

                    </div>

                    <h1 class="text-3xl font-black text-gray-900">
                        Study<span class="text-blue-500">Flow</span>
                    </h1>

                </a>

                <!-- MENU -->
                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('dashboard') }}"
                        class="nav-item {{ request()->routeIs('dashboard') ? 'active-nav' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ url('/tasks') }}"
                        class="nav-item {{ request()->is('tasks') ? 'active-nav' : '' }}">
                        Tasks
                    </a>

                    <a href="{{ url('/schedules') }}"
                        class="nav-item {{ request()->is('schedules') ? 'active-nav' : '' }}">
                        Schedules
                    </a>

                    <a href="{{ url('/reminders') }}"
                        class="nav-item {{ request()->is('reminders') ? 'active-nav' : '' }}">
                        Reminders
                    </a>

                    @if(auth()->user()->role === 'admin')

                        <a href="/admin"
                            class="admin-button">
                            Admin Panel
                        </a>

                    @endif

                </div>

            </div>

            <!-- RIGHT -->
            <div class="hidden md:flex items-center gap-5">

                <div class="text-right leading-tight">

                    <p class="text-sm text-gray-400">
                        Welcome Back
                    </p>

                    <h2 class="font-bold text-gray-900 text-lg">
                        {{ Auth::user()->name }}
                    </h2>

                </div>

                <!-- PROFILE -->
                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button
                            class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-cyan-400 text-white font-bold text-lg shadow-lg flex items-center justify-center hover:scale-105 transition">

                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <div class="px-4 py-3 border-b">

                            <p class="font-semibold text-gray-800">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ Auth::user()->email }}
                            </p>

                        </div>

                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                this.closest('form').submit();">

                                Logout

                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

        </div>

    </div>

</nav>