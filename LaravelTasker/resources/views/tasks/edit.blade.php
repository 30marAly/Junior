<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Task</h2>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif



        <form action="{{ route('tasks.update', $task) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium">Title</label>
                <input type="text" name="title" value="{{ $task->title }}" class="w-full border px-3 py-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Description</label>
                <textarea name="description" class="w-full border px-3 py-2 rounded">{{ $task->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Due Date</label>
                <input type="date" name="due_date" value="{{ $task->due_date }}" class="w-full border px-3 py-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Attachment</label>
                <input type="file" name="attachment" class="w-full">
                @if($task->attachment)
                    <p class="text-sm text-gray-500 mt-2">Current file: {{ $task->attachment }}</p>
                @endif
            </div>

            <div class="mb-4">
                <label for="status_id">Status:</label>
                <select name="status_id" id="status_id" required class="border px-2 py-1 rounded">
                    @foreach($statuses as $status)
                        <option value="{{ $status->id }}" {{ $task->status_id == $status->id ? 'selected' : '' }}>
                            {{ ucfirst($status->name) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-black px-4 py-2 rounded">Update</button>
        </form>
    </div>
</x-app-layout>
