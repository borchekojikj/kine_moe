@extends('layouts.dashboard-layout')

@section('title', 'Edit culture')

@section('content')
<form class="form-container" action="{{ route('cultures.update-culture', ['id' => $culture->id]) }}" method="post">
    @csrf
    @include('partials.title-field', ['value' => $culture->title])
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('cultures.view-cultures') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
