@extends('layouts.dashboard-layout')

@section('title', 'Add a culture')

@section('content')
<form class="form-container" action="{{ route('cultures.store-cultures') }}" method="post">
    @csrf
    @include('partials.title-field')
    <button type="submit" class="btn btn-primary">Add culture</button>
    <a href="{{ route('cultures.view-cultures') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
