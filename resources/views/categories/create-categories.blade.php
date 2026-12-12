@extends('layouts.dashboard-layout')

@section('title', 'Add a genre')

@section('content')
<form class="form-container" action="{{ route('categories.store-categories') }}" method="post">
    @csrf
    @include('partials.title-field')
    <button type="submit" class="btn btn-primary">Add genre</button>
    <a href="{{ route('categories.view-categories') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
