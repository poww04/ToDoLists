@extends('layouts.app')

@section('title', 'My Task List')

@section('content')

<h2>My Task List</h2>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <label for="title">Task Name:</label><br>
    <input type="text" id="title" name="title" required><br><br>

    <label for="description">Description:</label><br>
    <textarea id="description" name="description"></textarea><br><br>

    <button type="submit">Add Task</button>
</form>

<hr>

<table border="1">
    <thead>
        <tr>
            <th>Task Name</th>
            <th>Description</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->description }}</td>
                <td>{{ $task->status }}</td>
                <td>
                    
                    <a href="{{ route('tasks.edit', $task->id) }}">
                        <button type="button">Edit</button>
                    </a>

                    
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this task?')">Delete</button>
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

@endsection
