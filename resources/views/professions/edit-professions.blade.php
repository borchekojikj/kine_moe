@extends('layouts.dashboard-layout')

@section('title', 'Edit profession')

@section('content')
<form class="form-container" action="{{ route('professions.update-profession', ['id' => $profession->id]) }}" method="post">
    @csrf
    @include('partials.title-field', ['value' => $profession->title])
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('professions.view-professions') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
