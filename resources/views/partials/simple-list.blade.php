{{-- Genres, professions, cultures and interests. Expects $items, $one, $store, $edit and $delete. --}}
<div class="grid" style="grid-template-columns: repeat(auto-fit, minmax(min(380px, 100%), 1fr)); align-items: start">
    <div>
        <div class="bar">
            @include('partials.find')
            <span class="muted">{{ $items->count() }} in total</span>
        </div>
        <div class="panel list">
            <table class="table">
                <thead class="visually-hidden">
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td class="title-cell" style="display: table-cell"><strong>{{ $item->title }}</strong></td>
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
            @if ($items->isEmpty())
                <p class="none">Nothing here yet.</p>
            @endif
        </div>
    </div>

    <form class="panel" action="{{ route($store) }}" method="post">
        @csrf
        <h2>Add a {{ $one }}</h2>
        @include('partials.title-field')
        <button type="submit" class="btn btn-primary">Add {{ $one }}</button>
    </form>
</div>
