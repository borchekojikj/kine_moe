@extends('layouts.app')

@section('title', 'Create an account')
@section('bare', true)

@section('content')
<main class="door">
    @include('partials.door')
    <div class="door__form door__form--wide">
        <div>
            <h1>Create an account</h1>
            @livewire('multi-step-form')
            <p class="mt-4 mb-0"><a href="{{ route('login') }}">I already have an account</a></p>
        </div>
    </div>
</main>
@endsection
