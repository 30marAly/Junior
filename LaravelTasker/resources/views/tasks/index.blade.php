<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Tasks') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto">
        <a href="{{ route('tasks.create') }}" class="mb-4 inline-block bg-blue-500 text-black px-4 py-2 rounded">+ New Task</a>

        @if(session('success'))
            <div class="text-green-600 mb-4">{{ session('success') }}</div>
        @endif

        @forelse($tasks as $task)
            <div class="border p-4 rounded mb-4 bg-white shadow">
                <h3 class="text-xl font-bold">{{ $task->title }}</h3>
                <p>Status: {{ $task->status }}</p>
                <p>Due: {{ $task->due_date ?? 'No due date' }}</p>

                @if($task->attachment)
                    <p>
                        Attachment:
                        <a href="{{ asset('storage/' . $task->attachment) }}"
                           target="_blank"
                           class="text-blue-600 underline hover:text-blue-800">
                            View Attachment
                        </a>
                    </p>
                @endif

                <a href="{{ route('tasks.edit', $task) }}" class="text-blue-500 mr-2">Edit</a>

                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button class="text-red-500">Delete</button>
                </form>
            </div>
        @empty
            <p>No tasks found.</p>
        @endforelse
    </div>
</x-app-layout>
