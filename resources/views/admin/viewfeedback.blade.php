@extends('admin.home')

@section('content')
<div class="container mt-4">
    <h2 class="text-center mb-4 text-primary">User Feedbacks</h2>

    <!-- Feedback Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Feedback</th>
                        <th>Rating</th>
                        <th>Submitted By</th>
                        <th>Submitted On</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($feedbacks as $index => $feedback)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $feedback->comment ?? 'No Comment' }}</td>
                            <td>
                                <span class="badge bg-warning">
                                    {{ $feedback->rating ?? 'No Rating' }}
                                </span>
                            </td>
                            <td>{{ $feedback->user->name ?? 'Guest' }}</td>
                            <td>{{ $feedback->created_at->format('Y-m-d H:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No feedbacks found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .container {
        max-width: 1000px;
    }

    table thead th {
        background-color: #1A237E;
        color: white;
        text-align: center;
    }

    table tbody td {
        background-color: #283593;
        color: white;
        text-align: center;
        vertical-align: middle;
        transition: background-color 0.3s ease;
    }

    table tbody tr:hover td {
        background-color: #1A5276;
    }

    .badge {
        font-weight: bold;
        padding: 6px 12px;
        font-size: 0.9rem;
        border-radius: 0.5rem;
        color: black;
    }

    .badge.bg-warning {
        background-color: #665a2b; /* Yellow */
    }

    .table td[colspan="5"] {
        font-style: italic;
        background-color: #2C3E50;
        color: black;
    }
</style>
@endsection