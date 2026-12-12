@extends('layouts.dashboard-layout')

@section('title', 'Movies')

@section('content')
@include('partials.content-list', [
    'items' => $movies,
    'edit' => 'movies.edit-movie',
    'delete' => 'movies.delete-movie',
    'add' => 'Add a movie',
    'lead' => 'Director',
    'cast' => 'Actor',
    'castLabel' => 'Cast',
])
@endsection
