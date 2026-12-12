@extends('layouts.dashboard-layout')

@section('title', 'Cast and crew')

@section('content')
@php($workers->load('professions'))

<div class="bar">
    @include('partials.find')
    <span class="muted">{{ $workers->count() }} in total</span>
    <a href="{{ route('workers.create-workers') }}" class="btn btn-primary">Add a person</a>
</div>

<div class="panel list">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Professions</th>
                <th scope="col"><span class="visually-hidden">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workers as $worker)
                @php($name = "{$worker->first_name} {$worker->last_name}")
                <tr>
                    <td>
                        <div class="title-cell">
                            <span class="face face--light" aria-hidden="true">{{ mb_strtoupper(mb_substr($worker->first_name, 0, 1)) }}</span>
                            <strong>{{ $name }}</strong>
                        </div>
                    </td>
                    <td>
                        <div class="tags">
                            @foreach ($worker->professions->unique('id') as $profession)
                                <span class="tag">{{ $profession->title }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td>
                        <div class="acts">
                            <a class="btn btn-secondary" href="{{ route('workers.edit-worker', ['id' => $worker->id]) }}" aria-label="Edit {{ $name }}">Edit</a>
                            <a class="btn btn-danger" href="{{ route('workers.delete-worker', ['id' => $worker->id]) }}" data-sure="Delete {{ $name }}?" aria-label="Delete {{ $name }}">Delete</a>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
