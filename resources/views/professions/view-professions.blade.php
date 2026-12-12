@extends('layouts.dashboard-layout')

@section('title', 'Professions')

@section('content')
@include('partials.simple-list', [
    'items' => $professions,
    'one' => 'profession',
    'store' => 'professions.store-professions',
    'edit' => 'professions.edit-profession',
    'delete' => 'professions.delete-profession',
])
@endsection
