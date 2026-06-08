@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Card Leads</h4>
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>IP</th>
                        <th>Date</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($cardLeads as $lead)
                        <tr>
                            <td>{{ $lead->id }}</td>
                            <td>{{ $lead->digitalCard->name ?? '-' }}</td>
                            <td>{{ $lead->name ?? '-' }}</td>
                            <td>{{ $lead->email ?? '-' }}</td>
                            <td>{{ $lead->phone ?? '-' }}</td>
                            <td>{{ $lead->ip_address ?? '-' }}</td>
                            <td>{{ $lead->created_at ? $lead->created_at->format('d M Y h:i A') : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.card-leads.show', $lead->id) }}" class="btn btn-sm btn-info">
                                    View
                                </a>

                                <form action="{{ route('admin.card-leads.destroy', $lead->id) }}"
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
                            <td colspan="8" class="text-center">No leads found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $cardLeads->links() }}
    </div>
</div>
@endsection