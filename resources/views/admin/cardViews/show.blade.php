@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">View Details</h4>

        <a href="{{ route('admin.card-views.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="220">Card</th>
                <td>{{ $cardView->digitalCard->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>IP Address</th>
                <td>{{ $cardView->ip_address ?? '-' }}</td>
            </tr>

            <tr>
                <th>User Agent</th>
                <td>{{ $cardView->user_agent ?? '-' }}</td>
            </tr>

            <tr>
                <th>Referer</th>
                <td>{{ $cardView->referer ?? '-' }}</td>
            </tr>

            <tr>
                <th>Date</th>
                <td>{{ $cardView->created_at ? $cardView->created_at->format('d M Y h:i A') : '-' }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection