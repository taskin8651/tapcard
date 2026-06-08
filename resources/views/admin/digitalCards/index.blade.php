@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Digital Cards</h4>

        <a href="{{ route('admin.digital-cards.create') }}" class="btn btn-primary">
            Add Digital Card
        </a>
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
                        <th>Profile</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>User</th>
                        <th>Status</th>
                        <th>Public Link</th>
                        <th width="220">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($digitalCards as $card)
                        <tr>
                            <td>{{ $card->id }}</td>

                            <td>
                                @if($card->profile_picture)
                                    <img src="{{ asset('storage/' . $card->profile_picture) }}"
                                         width="45" height="45"
                                         style="object-fit:cover;border-radius:50%;">
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $card->name }}</td>
                            <td>{{ $card->company_name ?? '-' }}</td>
                            <td>{{ $card->user->name ?? '-' }}</td>

                            <td>
                                @if($card->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('card.public.show', $card->slug) }}" target="_blank">
                                    Open Card
                                </a>
                            </td>

                            <td>
                                <a href="{{ route('admin.digital-cards.show', $card->id) }}" class="btn btn-sm btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.digital-cards.edit', $card->id) }}" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.digital-cards.destroy', $card->id) }}"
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
                            <td colspan="8" class="text-center">No digital cards found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $digitalCards->links() }}
    </div>
</div>
@endsection