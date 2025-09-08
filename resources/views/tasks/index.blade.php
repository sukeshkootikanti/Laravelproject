<body class="bg-gray-100 font-sans">
<div class="max-w-3xl mx-auto p-6 bg-white shadow-md mt-10 rounded-lg">
    <h1 class="text-2xl font-bold mb-4">Task Manager</h1>

    <form method="GET" class="mb-4">
        <select name="project_id" onchange="this.form.submit()" class="border p-2 rounded">
            <option value="">All Projects</option>
            @foreach($projects as $project)
            <option value="{{ $project->id }}" {{ ($project_id==$project->id)?'selected':'' }}>
                {{ $project->name }}
            </option>
            @endforeach
        </select>
    </form>

    <form method="POST" action="/tasks" class="flex mb-4 gap-2">
        @csrf
        <input type="text" name="name" placeholder="Task Name" required class="flex-1 border p-2 rounded">
        <select name="project_id" class="border p-2 rounded">
            <option value="">Select Project</option>
            @foreach($projects as $project)
            <option value="{{ $project->id }}">{{ $project->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Add</button>
    </form>

    <ul id="task-list" class="space-y-2">
        @foreach($tasks as $task)
        <li data-id="{{ $task->id }}" class="flex justify-between items-center border p-2 rounded bg-gray-50">
            <form method="POST" action="/tasks/{{ $task->id }}" class="flex gap-2 flex-1">
                @csrf
                @method('PUT')
                <input type="text" name="name" value="{{ $task->name }}" class="flex-1 border p-1 rounded">
                <select name="project_id" class="border p-1 rounded">
                    <option value="">Select Project</option>
                    @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ ($task->project_id==$project->id)?'selected':'' }}>
                        {{ $project->name }}
                    </option>
                    @endforeach
                </select>
                <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">Update</button>
            </form>
            <form method="POST" action="/tasks/{{ $task->id }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
            </form>
        </li>
        @endforeach
    </ul>
</div>
