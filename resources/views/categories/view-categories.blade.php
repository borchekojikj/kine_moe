@extends('layouts.dashboard-layout')

@section('title', 'Genres')

@section('content')
@include('partials.simple-list', [
    'items' => $categories,
    'one' => 'genre',
    'store' => 'categories.store-categories',
    'edit' => 'categories.edit-category',
    'delete' => 'categories.delete-category',
])
@endsection
