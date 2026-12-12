@extends('layouts.dashboard-layout')

@section('title', 'Interests')

@section('content')
@include('partials.simple-list', [
    'items' => $interests,
    'one' => 'interest',
    'store' => 'interests.store-interests',
    'edit' => 'interests.edit-interest',
    'delete' => 'interests.delete-interest',
])
@endsection
