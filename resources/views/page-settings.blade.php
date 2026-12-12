@extends('layouts.dashboard-layout')

@section('title', 'Site settings')

@section('content')
<form class="form-container" action="{{ route('update-site-settings') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">Site name</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $data->title) }}">
                @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="slogan" class="form-label">Slogan</label>
                <input type="text" class="form-control @error('slogan') is-invalid @enderror" id="slogan" name="slogan" value="{{ old('slogan', $data->slogan) }}">
                @error('slogan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="promo" class="form-label">Promo</label>
                <input type="text" class="form-control @error('promo') is-invalid @enderror" id="promo" name="promo" value="{{ old('promo', $data->promo) }}">
                @error('promo')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
@endsection
