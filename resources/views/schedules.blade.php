<x-app-layout>

<div class="min-h-screen bg-orange-50 p-10">

    <h1 class="text-5xl font-bold text-orange-500 mb-10">
        Schedules
    </h1>

    <div class="space-y-5">

        @foreach(\App\Models\Schedule::latest()->get() as $schedule)

            <div class="bg-white rounded-3xl shadow p-8">

                <h2 class="text-2xl font-bold">
                    {{ $schedule->subject }}
                </h2>

                <p class="text-gray-500 mt-2">
                    {{ $schedule->day }}
                </p>

            </div>

        @endforeach

    </div>

</div>

</x-app-layout>