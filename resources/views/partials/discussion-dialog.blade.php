{{-- Reading and answering a discussion. resources/js/cinema.js fills it. --}}
<div class="modal fade" id="discussionDialog" tabindex="-1" aria-labelledby="discussionDialogTitle" aria-hidden="true"
    data-comments="{{ route('show-discussion') }}" data-add="{{ route('store-comment') }}" data-delete="{{ url('/delete-comment') }}" data-report="{{ route('report-comment') }}">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="discussionDialogTitle"></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="said" data-text></p>
                <h3 class="mt-4" data-heading>Comments</h3>
                <ul class="rows" data-list></ul>
            </div>
            <form class="modal-footer d-block">
                <label for="comment" class="form-label">Your comment</label>
                <textarea class="form-control" id="comment" name="comment" rows="2" maxlength="255" required></textarea>
                <p class="text-danger mb-0 mt-2" role="alert" data-error hidden></p>
                <button type="submit" class="btn btn-primary mt-3">Post comment</button>
            </form>
        </div>
    </div>
</div>

@vite('resources/js/cinema.js')
