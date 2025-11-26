<!DOCTYPE html>
<html>
<head>
    <title>Task List</title>
</head>
<body>

<h1>My Task List</h1>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <label>Task Name:</label><br>
    <input type="text" name="title" required><br><br>

    <label>Description:</label><br>
    <textarea name="description"></textarea><br><br>

    <button type="submit">Add Task</button>
</form>

<hr>

<table border="1">
    <thead>
        <tr>
            <th>Task Name</th>
            <th>Description</th>
            <th>Delete</th>
        </tr>
    </thead>

    <tbody>
        @forelse($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description }}</td>

                <td>
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No tasks yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>
