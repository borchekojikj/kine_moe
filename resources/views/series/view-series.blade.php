@extends('layouts.dashboard-layout')

@section('title', 'Series')

@section('content')
@include('partials.content-list', [
    'items' => $movies,
    'edit' => 'series.edit-series',
    'delete' => 'series.delete-series',
    'add' => 'Add a series',
    'lead' => 'Director',
    'cast' => 'Actor',
    'castLabel' => 'Cast',
])
@endsection
