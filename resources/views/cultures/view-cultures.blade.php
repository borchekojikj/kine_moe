@extends('layouts.dashboard-layout')

@section('title', 'Cultures')

@section('content')
@include('partials.simple-list', [
    'items' => $cultures,
    'one' => 'culture',
    'store' => 'cultures.store-cultures',
    'edit' => 'cultures.edit-culture',
    'delete' => 'cultures.delete-culture',
])
@endsection
