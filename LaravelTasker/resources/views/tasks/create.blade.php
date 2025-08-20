<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Create Task</h2>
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

        <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block font-medium">Title</label>
                <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Description</label>
                <textarea name="description" class="w-full border px-3 py-2 rounded"></textarea>
            </div>

            <div class="mb-4">
                <label for="due_date">Due Date:</label>
                <input type="date"
                    name="due_date"
                    id="due_date"
                    class="border px-2 py-1 rounded"
                    value="{{ old('due_date') }}">
            </div>

            <div class="mb-4">
                <label class="block font-medium">Attachment</label>
                <input type="file" name="attachment" class="w-full">
            </div>

            <label for="status_id">Status:</label>
            <select name="status_id" id="status_id" required class="border px-2 py-1 rounded">
                @foreach($statuses as $status)
                    <option value="{{ $status->id }}">{{ ucfirst($status->name) }}</option>
                @endforeach
            </select>


            <button type="submit" class="bg-green-600 text-black px-4 py-2 rounded">Save</button>
        </form>
    </div>
</x-app-layout>
