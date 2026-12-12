@extends('layouts.app')

@section('title', 'Home')

@section('content')
@php($messages = DB::table('user_messages')->where('user_id', Auth::id())->get())

<div id="messageContainer"></div>
@include('partials.cinema')

<script>
    // Assume messages is passed as a JSON-encoded string from the server
    var messages = '<?php echo json_encode($messages); ?>';

    try {
        // Parse the JSON string to an array
        messages = JSON.parse(messages);
    } catch (error) {
        console.error('Failed to parse messages:', error);
        messages = [];
    }

    var messageContainer = document.getElementById('messageContainer');

    // Check if messageContainer exists
    if (messageContainer) {
        // Loop through the messages and append them to the container
        messages.forEach(function(message) {
            var pTag = document.createElement('p');
            pTag.textContent = message.message;
            pTag.classList.add('alert', 'alert-danger'); // Add Bootstrap alert classes
            messageContainer.appendChild(pTag);

            setTimeout(function() {

                $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    url: `{{ route('/delete-user-message') }}`,
                    type: 'POST',
                    data: {
                        message_id: message.id
                    },

                    success: function(response) {
                        window.location.reload(); // Reload the page
                    }
                });
            }, 3000);
        });
    } else {
        console.error('Message container not found');
    }
</script>
@endsection
