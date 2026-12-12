{{-- The movies, series and podcasts lists. Expects $items, $edit, $delete (route names),
     $add (button text), $lead and $cast (profession titles) with their column labels. --}}
@php
    $items->load(['workers', 'categories']);
    $professions = \App\Models\Profession::pluck('id', 'title');
    $with = fn ($item, $title) => $item->workers->where('pivot.profession_id', $professions[$title] ?? 0)
        ->map(fn ($worker) => "{$worker->first_name} {$worker->last_name}")->unique()->implode(', ');
@endphp

<div class="bar">
    @include('partials.find')
    <span class="muted">{{ $items->count() }} in total</span>
    <a href="{{ route('contents.create-content') }}" class="btn btn-primary">{{ $add }}</a>
</div>

<div class="panel list">
    @if ($items->isEmpty())
        <p class="none">Nothing here yet.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Genres</th>
                    <th scope="col">{{ $lead }}</th>
                    <th scope="col">{{ $castLabel }}</th>
                    <th scope="col">Released</th>
                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>
                            <div class="title-cell">
                                <x-poster :content="$item" small />
                                <strong>{{ $item->title }}</strong>
                            </div>
                        </td>
                        <td>
                            <div class="tags">
                                @foreach ($item->categories->unique('id')->take(3) as $category)
                                    <span class="tag">{{ $category->title }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td>{{ $with($item, $lead) ?: 'Not set' }}</td>
                        <td>{{ Str::limit($with($item, $cast) ?: 'Not set', 70) }}</td>
                        <td class="num">{{ \Carbon\Carbon::parse($item->release_date)->format('j M Y') }}</td>
                        <td>
                            <div class="acts">
                                <a class="btn btn-secondary" href="{{ route($edit, ['id' => $item->id]) }}" aria-label="Edit {{ $item->title }}">Edit</a>
                                <a class="btn btn-danger" href="{{ route($delete, ['id' => $item->id]) }}" data-sure="Delete “{{ $item->title }}”?" aria-label="Delete {{ $item->title }}">Delete</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
