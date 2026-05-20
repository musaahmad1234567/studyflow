<x-app-layout>

<div class="min-h-screen bg-orange-50 p-10">

    <h1 class="text-5xl font-bold text-orange-500 mb-10">
        Reminders
    </h1>

    <div class="space-y-5">

        @foreach(\App\Models\Reminder::latest()->get() as $reminder)

            <div class="bg-white rounded-3xl shadow p-8">

                <h2 class="text-2xl font-bold">
                    {{ $reminder->task->title ?? '-' }}
                </h2>

                <p class="text-gray-500 mt-2">
                    {{ $reminder->reminder_date }}
                </p>

            </div>

        @endforeach

    </div>

</div>

</x-app-layout>