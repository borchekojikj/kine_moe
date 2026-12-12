@extends('layouts.dashboard-layout')

@section('title', 'Add a interest')

@section('content')
<form class="form-container" action="{{ route('interests.store-interests') }}" method="post">
    @csrf
    @include('partials.title-field')
    <button type="submit" class="btn btn-primary">Add interest</button>
    <a href="{{ route('interests.view-interests') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
