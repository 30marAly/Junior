<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>


    @if(session('success'))
        <div 
            id="toast-success"
            class="fixed bottom-5 right-5 z-50 flex items-center bg-green-100 text-green-800 border border-green-400 rounded-lg shadow-md p-4 animate-slide-in"
            style="width: 300px;"
            role="alert"
        >
            <!-- Icon -->
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <!-- Message -->
            <div class="ml-3 text-sm font-medium flex-1">
                {{ session('success') }}
            </div>

            <!-- Close -->
            <button onclick="document.getElementById('toast-success').remove()"
                    class="ml-3 text-green-700 hover:text-green-900 focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-success');
                if (toast) {
                    toast.style.opacity = '0';
                    setTimeout(() => toast.remove(), 500);
                }
            }, 4000);
        </script>

        <style>
            @keyframes slide-in {
                0% {
                    transform: translateY(20px);
                    opacity: 0;
                }
                100% {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            .animate-slide-in {
                animation: slide-in 0.5s ease-out;
            }
        </style>
    @endif

    <div class="py-12 max-w-4xl mx-auto">


        <a href="{{ route('tasks.create') }}" class="mb-4 inline-block bg-blue-500 text-black px-4 py-2 rounded">+ Add Task</a>

        <form method="GET" action="{{ route('dashboard') }}" class="mb-6 flex flex-col md:flex-row items-center gap-4">

            <div>
                <label>Search:</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search title or description"
                       class="border px-2 py-1 rounded">
            </div>

            <div>
                <label>Status:</label>
                <select name="status" class="border px-2 py-1 rounded">
                    <option value="">All</option>
                    @foreach($statuses as $s)
                        <option value="{{ $s->id }}" {{ $status == $s->id ? 'selected' : '' }}>
                            {{ ucfirst($s->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>From Date:</label>
                <input type="date" name="from" value="{{ $from }}" class="border px-2 py-1 rounded">
            </div>

            <div>
                <label>To Date:</label>
                <input type="date" name="to" value="{{ $to }}" class="border px-2 py-1 rounded">
            </div>

            <button type="submit" class="bg-gray-800 text-black px-4 py-2 rounded">Filter</button>
        </form>


        <h3 class="text-lg font-bold mb-2">Your Tasks</h3>

        @forelse($tasks as $task)
            <div class="border p-4 rounded mb-4 bg-white shadow">
                <h4 class="text-lg font-semibold">{{ $task->title }}</h4>
                <p>Status: {{ ucfirst($task->status->name) }}</p>
                <p>Due: {{ $task->due_date ?? 'No due date' }}</p>
                <p>Description: {{ $task->description ?? 'No description' }}</p>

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
            <p class="text-gray-600">No tasks{{ ($status || $from || $to || $search) ? ' matching your filter.' : ' yet.' }}</p>
        @endforelse
    </div>
</x-app-layout>
