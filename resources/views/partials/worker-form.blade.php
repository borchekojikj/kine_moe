{{-- Expects $action and $button, and $worker when editing. --}}
@php($worker = $worker ?? null)
@php($picked = old('professions', $worker?->professions->pluck('id')->all() ?? []))
<form class="form-container" action="{{ $action }}" method="post">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="first_name" class="form-label">First name</label>
            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name', $worker?->first_name) }}">
        </div>
        <div class="col-md-6 mb-3">
            <label for="last_name" class="form-label">Last name</label>
            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name', $worker?->last_name) }}">
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="dropdownProfessions">Professions</label>
        <div class="dropdown">
            <button class="btn dropdown-toggle" type="button" id="dropdownProfessions" data-bs-toggle="dropdown" aria-expanded="false">Choose professions</button>
            <ul class="dropdown-menu" aria-labelledby="dropdownProfessions">
                @foreach ($professions as $profession)
                    <li>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="{{ $profession->id }}" id="profession{{ $profession->id }}" name="professions[]" @checked(in_array($profession->id, $picked))>
                            <label class="form-check-label" for="profession{{ $profession->id }}">{{ $profession->title }}</label>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="mb-4">
        <label for="bio" class="form-label">Biography</label>
        <textarea class="form-control" id="bio" name="bio">{{ old('bio', $worker?->bio) }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">{{ $button }}</button>
    <a href="{{ route('workers.view-workers') }}" class="btn btn-secondary">Cancel</a>
</form>
