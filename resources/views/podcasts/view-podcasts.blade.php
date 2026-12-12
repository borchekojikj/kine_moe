@extends('layouts.dashboard-layout')

@section('title', 'Podcasts')

@section('content')
@include('partials.content-list', [
    'items' => $movies,
    'edit' => 'podcasts.edit-podcasts',
    'delete' => 'podcasts.delete-podcasts',
    'add' => 'Add a podcast',
    'lead' => 'Host',
    'cast' => 'Producer',
    'castLabel' => 'Producers',
])
@endsection
