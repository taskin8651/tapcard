@extends('layouts.admin')

@section('page-title', 'Digital Cards')

@section('content')

<div class="admin-page-head">
    <div>
        <h2 class="admin-page-title">Digital Cards</h2>
        <p class="admin-page-subtitle">
            Manage all digital business cards, profile links and card status
        </p>
    </div>

    @can('digital_card_create')
        <a href="{{ route('admin.digital-cards.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i>
            Add Digital Card
        </a>
    @endcan
</div>

<div class="stats-grid">
    <div class="stat-card">
        <p class="stat-label">Total Cards</p>
        <p class="stat-value">{{ $digitalCards->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Active Cards</p>
        <p class="stat-value">{{ $digitalCards->where('is_active', 1)->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Inactive Cards</p>
        <p class="stat-value">{{ $digitalCards->where('is_active', 0)->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Added Today</p>
        <p class="stat-value">{{ $digitalCards->where('created_at', '>=', now()->startOfDay())->count() }}</p>
    </div>
</div>

<div class="page-card">
    <div class="page-card-header">
        <p class="page-card-title">All Digital Cards</p>

        <span class="page-card-note">
            <i class="fas fa-info-circle"></i>
            Public cards can be opened using profile link
        </span>
    </div>

    <div class="page-card-table">
        <table class="min-w-full datatable datatable-DigitalCard">
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th>ID</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Company</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Public Link</th>
                    <th style="text-align:right;">{{ trans('global.actions') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach($digitalCards as $card)
                    <tr data-entry-id="{{ $card->id }}">
                        <td></td>

                        <td>
                            <span class="id-text">#{{ $card->id }}</span>
                        </td>

                        <td>
                            <div class="inline-flex-center">
                                @if($card->profile_picture)
                                    <img src="{{ asset('storage/' . $card->profile_picture) }}"
                                         alt="{{ $card->name }}"
                                         class="avatar-circle"
                                         style="object-fit:cover;">
                                @else
                                    @php
                                        $colors = ['#4F46E5','#0EA5E9','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6'];
                                        $color  = $colors[$card->id % count($colors)];
                                    @endphp

                                    <div class="avatar-circle" style="background: {{ $color }};">
                                        {{ strtoupper(substr($card->name, 0, 1)) }}
                                    </div>
                                @endif

                                <div>
                                    <p class="table-main-text">{{ $card->name }}</p>
                                    <p class="table-sub-text">{{ $card->title ?? 'Digital Card' }}</p>
                                </div>
                            </div>
                        </td>

                        <td>
                            <p class="table-main-text">{{ $card->name }}</p>
                            <p class="table-sub-text">{{ $card->email ?? 'No email added' }}</p>
                        </td>

                        <td>
                            <p class="table-main-text">{{ $card->company_name ?? '—' }}</p>
                            <p class="table-sub-text">{{ $card->phone ?? 'No phone added' }}</p>
                        </td>

                        <td>
                            @if($card->user)
                                <div class="inline-flex-center">
                                    <div class="avatar-circle" style="background:#111827;">
                                        {{ strtoupper(substr($card->user->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="table-main-text">{{ $card->user->name }}</p>
                                        <p class="table-sub-text">Owner</p>
                                    </div>
                                </div>
                            @else
                                <span style="font-size:12px; color:#94A3B8;">—</span>
                            @endif
                        </td>

                        <td>
                            @if($card->is_active)
                                <div class="d-flex align-items-center gap-2">
                                    <span class="status-dot status-success"></span>
                                    <span style="font-size:12.5px; color:#166534;">Active</span>
                                </div>
                            @else
                                <div class="d-flex align-items-center gap-2">
                                    <span class="status-dot status-warning"></span>
                                    <span style="font-size:12.5px; color:#92400E;">Inactive</span>
                                </div>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('card.public.show', $card->slug) }}"
                               target="_blank"
                               class="btn-outline">
                                <i class="fas fa-external-link-alt"></i>
                                Open
                            </a>
                        </td>

                        <td>
                            <div class="action-row">
                                @can('digital_card_show')
                                    <a href="{{ route('admin.digital-cards.show', $card->id) }}" class="btn-outline">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>
                                @endcan

                                @can('digital_card_edit')
                                    <a href="{{ route('admin.digital-cards.edit', $card->id) }}" class="btn-outline btn-outline-edit">
                                        <i class="fas fa-pencil-alt"></i>
                                        Edit
                                    </a>
                                @endcan

                                @can('digital_card_delete')
                                    <form action="{{ route('admin.digital-cards.destroy', $card->id) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('{{ trans('global.areYouSure') }}')">
                                        @method('DELETE')
                                        @csrf

                                        <button type="submit" class="btn-outline btn-outline-danger">
                                            <i class="fas fa-trash-alt"></i>
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('scripts')
@parent
<script>
$(function () {
    initAdminDataTable('.datatable-DigitalCard', {
        canDelete: @can('digital_card_delete') true @else false @endcan,
        massDeleteUrl: "{{ route('admin.digital-cards.massDestroy') }}",
        deleteText: "{{ trans('global.datatables.delete') }}",
        zeroSelectedText: "{{ trans('global.datatables.zero_selected') }}",
        confirmText: "{{ trans('global.areYouSure') }}",
        searchPlaceholder: 'Search digital cards...',
        infoText: 'Showing _START_–_END_ of _TOTAL_ digital cards'
    });
});
</script>
@endsection