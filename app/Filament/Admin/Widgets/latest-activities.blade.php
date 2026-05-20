<x-filament::widget>

    <x-filament::card>

        <h2 class="text-2xl font-bold mb-6">
            Latest Tasks
        </h2>

        <div class="space-y-4">

            @foreach($this->getTasks() as $task)

                <div class="border rounded-xl p-4">

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="font-bold">
                                {{ $task->title }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ $task->subject }}
                            </p>

                        </div>

                        <span class="text-sm bg-orange-500 text-white px-3 py-1 rounded-full">
                            {{ $task->status }}
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

    </x-filament::card>

</x-filament::widget>