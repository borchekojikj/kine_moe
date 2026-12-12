@extends('layouts.dashboard-layout')

@section('title', 'Edit person')

@section('content')
@include('partials.worker-form', ['action' => route('worker.update-worker', ['id' => $worker->id]), 'button' => 'Save'])
@endsection
