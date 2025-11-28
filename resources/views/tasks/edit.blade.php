@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')

<h2>Edit Task</h2>

<form action="{{ route('tasks.update', $task->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label for="title">Title:</label><br>
    <input type="text" id="title" name="title" value="{{ $task->title }}" required><br><br>

    <label for="description">Description:</label><br>
    <textarea id="description" name="description">{{ $task->description }}</textarea><br><br>

    <label for="status">Status:</label><br>
    <select id="status" name="status">
        <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
    </select><br><br>

    <button type="submit">Update Task</button>
</form>

@endsection
