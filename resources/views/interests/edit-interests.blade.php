@extends('layouts.dashboard-layout')

@section('title', 'Edit interest')

@section('content')
<form class="form-container" action="{{ route('interests.update-interest', ['id' => $interest->id]) }}" method="post">
    @csrf
    @include('partials.title-field', ['value' => $interest->title])
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('interests.view-interests') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
