<nav class="bg-white p-4 shadow mb-6">
    <a href="{{ route('tasks.index') }}" class="mr-4">All Tasks</a>
    <a href="{{ route('tasks.create') }}" class="mr-4">New Task</a>
    <span class="text-sm text-gray-600">Logged in as {{ auth()->user()->name }}</span>
</nav>
