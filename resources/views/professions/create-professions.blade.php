@extends('layouts.dashboard-layout')

@section('title', 'Add a profession')

@section('content')
<form class="form-container" action="{{ route('professions.store-professions') }}" method="post">
    @csrf
    @include('partials.title-field')
    <button type="submit" class="btn btn-primary">Add profession</button>
    <a href="{{ route('professions.view-professions') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
