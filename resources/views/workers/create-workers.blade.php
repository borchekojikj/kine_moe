@extends('layouts.dashboard-layout')

@section('title', 'Add a person')

@section('content')
@include('partials.worker-form', ['action' => route('workers.store-workers'), 'button' => 'Add person'])
@endsection
