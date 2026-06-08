@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="mb-0">Card Views</h4>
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
                        <th>IP Address</th>
                        <th>User Agent</th>
                        <th>Referer</th>
                        <th>Date</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($cardViews as $view)
                        <tr>
                            <td>{{ $view->id }}</td>
                            <td>{{ $view->digitalCard->name ?? '-' }}</td>
                            <td>{{ $view->ip_address ?? '-' }}</td>
                            <td style="max-width:260px;">
                                {{ \Illuminate\Support\Str::limit($view->user_agent, 80) }}
                            </td>
                            <td style="max-width:220px;">
                                {{ \Illuminate\Support\Str::limit($view->referer, 60) }}
                            </td>
                            <td>{{ $view->created_at ? $view->created_at->format('d M Y h:i A') : '-' }}</td>
                            <td>
                                <a href="{{ route('admin.card-views.show', $view->id) }}" class="btn btn-sm btn-info">
                                    View
                                </a>

                                <form action="{{ route('admin.card-views.destroy', $view->id) }}"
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
                            <td colspan="7" class="text-center">No views found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $cardViews->links() }}
    </div>
</div>
@endsection