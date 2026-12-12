{{-- Log in, register and passwords: the logo's eye looks into a cinema. --}}
<div class="door__eye">
    <a class="brand" href="{{ route('login') }}">@include('partials.eye') Kine Moe</a>
    <svg viewBox="0 0 600 310" role="img" aria-label="An eye with a play button, looking at empty red cinema seats">
        <defs><clipPath id="lens"><path d="M14 155Q300-105 586 155Q300 415 14 155z" /></clipPath></defs>
        <g class="eye-lids">
            <image href="{{ asset('images/cinema.jpg') }}" x="0" y="-62" width="600" height="400" preserveAspectRatio="xMidYMid slice" clip-path="url(#lens)" />
            <path d="M14 155Q300-105 586 155Q300 415 14 155z" fill="none" stroke="#fff" stroke-width="13" stroke-linejoin="round" />
        </g>
        <path d="M262 94L368 155L262 216z" fill="#d11f2b" stroke="#d11f2b" stroke-width="16" stroke-linejoin="round" />
    </svg>
    <p>Film from Macedonia and the Balkans.</p>
</div>
