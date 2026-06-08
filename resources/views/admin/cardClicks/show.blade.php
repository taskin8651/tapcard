@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Click Details</h4>

        <a href="{{ route('admin.card-clicks.index') }}" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="220">Card</th>
                <td>{{ $cardClick->digitalCard->name ?? '-' }}</td>
            </tr>

            <tr>
                <th>Click Type</th>
                <td>
                    <span class="badge bg-primary">
                        {{ $cardClick->type ?? '-' }}
                    </span>
                </td>
            </tr>

            <tr>
                <th>IP Address</th>
                <td>{{ $cardClick->ip_address ?? '-' }}</td>
            </tr>

            <tr>
                <th>Date</th>
                <td>{{ $cardClick->created_at ? $cardClick->created_at->format('d M Y h:i A') : '-' }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection