@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Card Clicks</h4>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Card</th>
                        <th>Click Type</th>
                        <th>IP Address</th>
                        <th>Date</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($cardClicks as $click)
                        <tr>
                            <td>{{ $click->id }}</td>
                            <td>{{ $click->digitalCard->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $click->type ?? '-' }}
                                </span>
                            </td>
                            <td>{{ $click->ip_address ?? '-' }}</td>
                            <td>{{ $click->created_at ? $click->created_at->format('d M Y h:i A') : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.card-clicks.show', $click->id) }}" class="btn btn-sm btn-info">
                                    View
                                </a>

                                <form action="{{ route('admin.card-clicks.destroy', $click->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No clicks found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $cardClicks->links() }}
    </div>
</div>
@endsection