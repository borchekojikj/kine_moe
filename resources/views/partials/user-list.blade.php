{{-- The table on the three user pages. The dialogs and scripts below it read the data attributes. --}}
@php($users->load(['subscription', 'user_privacy', 'user_role', 'interests', 'cultures', 'categories', 'engagements', 'discussions', 'activities.user']))

<div class="bar">
    @include('partials.find')
    <span class="muted">{{ $users->count() }} in total</span>
</div>

<div class="panel list">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Role</th>
                <th scope="col">Points</th>
                <th scope="col"><span class="visually-hidden">Actions</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>
                        <div class="title-cell">
                            <span class="face face--light" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->first_name, 0, 1)) }}</span>
                            <div>
                                <strong>{{ $user->first_name }} {{ $user->last_name }}</strong>
                                <span class="muted">{{ $user->username }} · {{ $user->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="tags">
                            <span class="tag">{{ $user->user_role->title === 'Regular' ? 'Viewer' : $user->user_role->title }}</span>
                            @if ($user->status == 2)
                                <span class="tag tag--off">Suspended</span>
                            @endif
                        </div>
                    </td>
                    <td class="num">{{ $user->points ?? 0 }}</td>
                    <td>
                        <div class="acts">
                            <button type="button" class="btn btn-secondary view-user" aria-label="View {{ $user->username }}" data-user="{{ json_encode(['id' => $user->id, 'username' => $user->username, 'first_name' => $user->first_name, 'last_name' => $user->last_name, 'email' => $user->email, 'interests' => $user->interests, 'cultures' => $user->cultures, 'sub_plan' => $user->subscription->sub_type, 'age' => $user->age, 'gender' => $user->gender, 'privacy' => $user->user_privacy->title, 'role' => $user->user_role->title, 'engagements' => $user->engagements, 'discussions' => $user->discussions]) }}">View</button>
                            <a class="btn btn-secondary edit-user" aria-label="Edit {{ $user->username }}" data-id="{{ $user->id }}" data-username="{{ $user->username }}" data-first-name="{{ $user->first_name }}" data-categories="{{ json_encode($user->categories->pluck('title')->toArray()) }}" data-last-name="{{ $user->last_name }}" data-email="{{ $user->email }}" data-age="{{ $user->age }}" data-gender="{{ $user->gender }}" data-interests="{{ json_encode($user->interests->pluck('title')->toArray()) }}" data-cultures="{{ json_encode($user->cultures->pluck('title')->toArray()) }}" data-sub="{{ $user->subscription->sub_type }}" data-privacy="{{ $user->user_privacy->title }}" data-role="{{ $user->user_role->title }}" href="#">Edit</a>
                            @if ($hasActivity ?? false)
                                <a class="btn btn-secondary view-user-activities" aria-label="Activity of {{ $user->username }}" data-bs-toggle="modal" data-bs-target="#viewUserActivities" data-user-activities="{{ $user->activities }}" href="#">Activity</a>
                                <a class="btn btn-danger delete-user" aria-label="Delete {{ $user->username }}" href="{{ route('users.delete-user', ['id' => $user->id]) }}" data-confirm-message="Are you sure you want to delete {{ $user->username }}?">Delete</a>
                            @else
                                <a class="btn btn-danger" aria-label="Delete {{ $user->username }}" href="{{ route('users.delete-user', ['id' => $user->id]) }}" data-sure="Delete {{ $user->username }}?">Delete</a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

