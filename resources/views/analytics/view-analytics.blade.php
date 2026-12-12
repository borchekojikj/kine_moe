@extends('layouts.dashboard-layout')

@section('title', 'Analytics')

@section('content')
@php
    // Colors checked for color blindness and contrast on white.
    $mix = collect([
        ['Movies', $movies->count(), '#2463c9'],
        ['Series', $series->count(), '#d97706'],
        ['Podcasts', $podcasts->count(), '#0f8a72'],
    ]);
    $total = max(1, $mix->sum(1));
@endphp

<div class="stack">
    <section class="panel" aria-label="Totals">
        <dl class="facts">
            <div><dt>Viewers</dt><dd>{{ $breadcrumbs['regular'] }}</dd></div>
            <div><dt>Artists</dt><dd>{{ $breadcrumbs['artists'] }}</dd></div>
            <div><dt>Discussions</dt><dd>{{ $breadcrumbs['discussions'] }}</dd></div>
            <div><dt>Likes and dislikes</dt><dd>{{ $breadcrumbs['engagements'] }}</dd></div>
        </dl>
    </section>

    <section class="panel" aria-labelledby="mix-title">
        <h2 id="mix-title">What is in the catalog</h2>
        <div class="mix">
            @foreach ($mix as [$name, $count, $color])
                <span style="width: {{ $count / $total * 100 }}%; background: {{ $color }}" title="{{ $name }}: {{ $count }} ({{ round($count / $total * 100) }}%)"></span>
            @endforeach
        </div>
        <ul class="keys">
            @foreach ($mix as [$name, $count, $color])
                <li><i style="background: {{ $color }}"></i> <strong>{{ $count }}</strong> {{ $name }}, {{ round($count / $total * 100) }}%</li>
            @endforeach
        </ul>
    </section>

    <section class="panel" aria-labelledby="week-title">
        <h2 id="week-title">Likes and dislikes, last seven days</h2>
        @if ($engagementsByDate->isEmpty())
            <p class="muted m-0">Nobody reacted to a discussion in the last seven days.</p>
        @else
            <ul class="keys mt-0 mb-3">
                <li><i style="background: #2463c9"></i> Likes</li>
                <li><i style="background: #d97706"></i> Dislikes</li>
            </ul>
            <div class="chart"><canvas id="lineChart" aria-hidden="true"></canvas></div>
            <details class="mt-3">
                <summary class="fw-bold">Show the numbers</summary>
                <table class="table mt-2">
                    <thead>
                        <tr><th scope="col">Day</th><th scope="col">Likes</th><th scope="col">Dislikes</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($engagementsByDate as $day)
                            <tr><td>{{ \Carbon\Carbon::parse($day->date)->format('j M') }}</td><td class="num">{{ $day->positive_reactions }}</td><td class="num">{{ $day->negative_reactions }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </details>
        @endif
    </section>
</div>

@if ($engagementsByDate->isNotEmpty())
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const days = @json($engagementsByDate);
            const line = (label, key, color) => ({
                label,
                data: days.map((day) => Number(day[key])),
                borderColor: color,
                backgroundColor: color,
                borderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
            });

            Chart.defaults.font.family = "'Sofia Sans', sans-serif";
            Chart.defaults.font.size = 15;
            Chart.defaults.color = '#5a606b';

            new Chart(document.getElementById('lineChart'), {
                type: 'line',
                data: {
                    labels: days.map((day) => new Date(`${day.date}T00:00`).toLocaleDateString('en-GB', { day: 'numeric', month: 'short' })),
                    datasets: [line('Likes', 'positive_reactions', '#2463c9'), line('Dislikes', 'negative_reactions', '#d97706')],
                },
                options: {
                    maintainAspectRatio: false,
                    // One readout for both lines, wherever the pointer is.
                    interaction: { mode: 'index', intersect: false },
                    scales: {
                        x: { grid: { display: false }, border: { color: '#d9dde3' } },
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#edeff2' }, border: { display: false } },
                    },
                    plugins: { legend: { display: false }, tooltip: { backgroundColor: '#141518', padding: 12, cornerRadius: 8, usePointStyle: true } },
                },
            });
        });
    </script>
@endif
@endsection
