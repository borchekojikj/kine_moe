@extends('layouts.dashboard-layout')

@section('title', 'Dashboard')

@section('content')
@php
    $activities->load('user');
    $open = $reports->count() + $comment_reports->count();
@endphp

<div class="stack">
    <section class="panel panel--ink watch" aria-labelledby="open-reports">
        <svg viewBox="0 0 520 270" role="img" aria-label="{{ $open }} open reports">
            <g class="eye-lids">
                <path d="M12 135Q260-88 508 135Q260 358 12 135z" fill="#24262b" stroke="#fff" stroke-width="11" stroke-linejoin="round" />
                <circle cx="260" cy="135" r="92" fill="#d11f2b" />
            </g>
            <text class="eye-number" x="260" y="139" text-anchor="middle" dominant-baseline="middle">{{ $open }}</text>
        </svg>
        <div class="stack" style="gap: 18px">
            <h2 id="open-reports" class="m-0">{{ $open === 1 ? 'Report' : 'Reports' }} to look at</h2>
            <p class="m-0">{{ $reports->count() }} about members, {{ $comment_reports->count() }} about comments.</p>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#viewReports">Review members</button>
                <button type="button" class="btn" data-bs-toggle="modal" data-bs-target="#viewContentReports">Review comments</button>
            </div>
        </div>
    </section>

    <section class="panel" aria-labelledby="week">
        <h2 id="week">Numbers</h2>
        <dl class="facts">
            <div><dt>New discussions this week</dt><dd>{{ $discussionsLastWeek->count() }}</dd></div>
            <div><dt>Reactions this week</dt><dd>{{ $engagementsLastWeek->count() }}</dd></div>
            <div><dt>Movies</dt><dd>{{ $movieCount }}</dd></div>
            <div><dt>Members</dt><dd>{{ $users->count() }}</dd></div>
        </dl>
    </section>

    <div class="grid">
        <section class="panel" aria-labelledby="latest">
            <h2 id="latest">Latest activity</h2>
            <ul class="rows">
                @forelse ($activities->take(5) as $activity)
                    <li>
                        <span class="face face--light" aria-hidden="true">{{ mb_strtoupper(mb_substr($activity->user->username, 0, 1)) }}</span>
                        <div>{{ $activity->action }}<small>{{ $activity->user->username }}, {{ $activity->created_at->diffForHumans() }}</small></div>
                    </li>
                @empty
                    <li>Nothing has happened yet.</li>
                @endforelse
            </ul>
            <button type="button" class="btn btn-secondary mt-3" data-bs-toggle="modal" data-bs-target="#viewActivities">See all activity</button>
        </section>

        <section class="panel" aria-labelledby="suspended">
            <h2 id="suspended">Suspended members</h2>
            <ul class="rows">
                @forelse ($suspended_users->take(5) as $user)
                    <li>
                        <span class="face face--light" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->first_name, 0, 1)) }}</span>
                        <div>{{ $user->first_name }} {{ $user->last_name }}<small>{{ $user->username }}</small></div>
                    </li>
                @empty
                    <li>Nobody is suspended.</li>
                @endforelse
            </ul>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#viewSuspendedUsers">See all {{ $suspended_users->count() }}</button>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#awardPoints">Award points</button>
            </div>
        </section>
    </div>
</div>

<!-- View Reports Modal -->
<div class="modal fade" id="viewReports" tabindex="-1" aria-labelledby="viewReportsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewReportsLabel">Reported members</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Comment</th>
                                <th scope="col">Owner</th>
                                <th scope="col">Reported User</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reports as $report)
                            <tr>
                                <td>{{ $report->id }}</td>
                                <td>{{ $report->comment }}</td>
                                <td>{{ $report->report_owner }}</td>
                                <td>{{ $report->user->username }}</td>
                                <td>
                                    <a href="{{ route('/suspend-user', ['id' => $report->reported_user, 'report_id' => $report->id]) }}" class="btn btn-secondary">Suspend</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Content Reports Modal -->
<div class="modal fade" id="viewContentReports" tabindex="-1" aria-labelledby="viewContentReportsLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewContentReportsLabel">Reported comments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Comment</th>
                                <th scope="col">Owner</th>
                                <th scope="col">Comment Owner</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($comment_reports as $report)
                            <tr>
                                <td>{{ $report->id }}</td>
                                <td>{{ $report->comment }}</td>
                                <td>{{ $report->report_owner }}</td>
                                <td>{{ $report->comment_owner }}</td>
                                <td>
                                    <a class="btn btn-danger" id="delete-comment-button" data-comment-id="{{$report->comment_id}}">Delete Comment</a>
                                    <a href="{{ route('/suspend-user', ['id' => $report->comment_owner, 'report_id' => $report->id]) }}" class="btn btn-secondary">Suspend</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Suspended Users Modal -->
<div class="modal fade" id="viewSuspendedUsers" tabindex="-1" aria-labelledby="viewSuspendedUsersLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewSuspendedUsersLabel">Suspended members</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">First Name</th>
                                <th scope="col">Last Name</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suspended_users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->first_name }}</td>
                                <td>{{ $user->last_name }}</td>
                                <td>
                                    <a href="{{ route('/remove-suspension', ['id' => $user->id]) }}" class="btn btn-secondary">Lift suspension</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- View Activities Modal -->
<div class="modal fade" id="viewActivities" tabindex="-1" aria-labelledby="viewActivitiesLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewActivitiesLabel">Activity</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Username</th>
                                <th scope="col">Action</th>
                                <th scope="col">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                            <tr>
                                <td>{{ $activity->id }}</td>
                                <td>{{ $activity->user->username }}</td>
                                <td>{{ $activity->action }}</td>
                                <td>{{ $activity->created_at }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Award Points Modal -->
<div class="modal fade" id="awardPoints" tabindex="-1" aria-labelledby="awardPointsLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="awardPointsLabel">Award points</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('award-points') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="select-user" class="form-label">Member</label>
                                <select class="form-select" id="select-user" name="user_id">
                                    <option value="" selected disabled>Choose</option>
                                    @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->first_name . " " . $user->last_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="points" class="form-label">Points</label>
                                <select class="form-select" id="points" name="points">
                                    <option value="" selected disabled>Choose</option>
                                    <option value="10">10 Points</option>
                                    <option value="25">25 Points</option>
                                    <option value="50">50 Points</option>
                                    <option value="125">125 Points</option>
                                    <option value="150">150 Points</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Award points</button>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Add event listeners for delete buttons
    const deleteButtons = document.querySelectorAll('#delete-comment-button');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const commentId = this.getAttribute('data-comment-id');;
            deleteComment(commentId);
            window.location.reload();
        });
    });


    function deleteComment(commentId) {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: `/delete-comment/${commentId}`,
            type: 'POST',

            success: function(response) {
                // Assuming the server returns the updated list of comments after deletion

                console.log(response);

            },
            error: function(xhr, status, error) {
                console.error(`Error deleting comment: ${error}`);
                // Handle error (e.g., show a message to the user)
            }
        });
    }
</script>

@endsection