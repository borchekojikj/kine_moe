@extends('layouts.dashboard-layout')

@section('title', 'Edit genre')

@section('content')
<form class="form-container" action="{{ route('categories.update-category', ['id' => $category->id]) }}" method="post">
    @csrf
    @include('partials.title-field', ['value' => $category->title])
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('categories.view-categories') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
