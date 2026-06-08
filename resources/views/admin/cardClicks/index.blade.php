@extends('layouts.admin')

@section('page-title', 'Card Clicks')

@section('content')

<div class="admin-page-head">
    <div>
        <h2 class="admin-page-title">Card Clicks</h2>
        <p class="admin-page-subtitle">
            Track button clicks from public digital card profiles
        </p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <p class="stat-label">Total Clicks</p>
        <p class="stat-value">{{ $cardClicks->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Call Clicks</p>
        <p class="stat-value">{{ $cardClicks->where('type', 'call')->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">WhatsApp Clicks</p>
        <p class="stat-value">{{ $cardClicks->where('type', 'whatsapp')->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Today Clicks</p>
        <p class="stat-value">{{ $cardClicks->where('created_at', '>=', now()->startOfDay())->count() }}</p>
    </div>
</div>

<div class="page-card">
    <div class="page-card-header">
        <p class="page-card-title">All Card Clicks</p>

        <span class="page-card-note">
            <i class="fas fa-info-circle"></i>
            Clicks are tracked from public profile actions
        </span>
    </div>

    <div class="page-card-table">
        <table class="min-w-full datatable datatable-CardClick">
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th>ID</th>
                    <th>Card</th>
                    <th>Click Type</th>
                    <th>IP Address</th>
                    <th>Date</th>
                    <th style="text-align:right;">{{ trans('global.actions') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach($cardClicks as $click)
                    <tr data-entry-id="{{ $click->id }}">
                        <td></td>

                        <td>
                            <span class="id-text">#{{ $click->id }}</span>
                        </td>

                        <td>
                            @if($click->digitalCard)
                                <div class="inline-flex-center">
                                    @if($click->digitalCard->profile_picture)
                                        <img src="{{ asset('storage/' . $click->digitalCard->profile_picture) }}"
                                             class="avatar-circle"
                                             style="object-fit:cover;"
                                             alt="{{ $click->digitalCard->name }}">
                                    @else
                                        @php
                                            $colors = ['#4F46E5','#0EA5E9','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6'];
                                            $color  = $colors[$click->digitalCard->id % count($colors)];
                                        @endphp

                                        <div class="avatar-circle" style="background: {{ $color }};">
                                            {{ strtoupper(substr($click->digitalCard->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="table-main-text">{{ $click->digitalCard->name }}</p>
                                        <p class="table-sub-text">{{ $click->digitalCard->company_name ?? 'Digital Card' }}</p>
                                    </div>
                                </div>
                            @else
                                <span style="font-size:12px; color:#94A3B8;">—</span>
                            @endif
                        </td>

                        <td>
                            <span class="role-tag">
                                {{ ucwords(str_replace('_', ' ', $click->type ?? '-')) }}
                            </span>
                        </td>

                        <td style="color:#475569;">
                            {{ $click->ip_address ?? '-' }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="status-dot status-success"></span>
                                <span style="font-size:12.5px; color:#374151;">
                                    {{ $click->created_at ? $click->created_at->format('d M Y h:i A') : '-' }}
                                </span>
                            </div>
                        </td>

                        <td>
                            <div class="action-row">
                                @can('card_click_access')
                                    <a href="{{ route('admin.card-clicks.show', $click->id) }}" class="btn-outline">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>
                                @endcan

                                @can('card_click_access')
                                    <form action="{{ route('admin.card-clicks.destroy', $click->id) }}"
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
    initAdminDataTable('.datatable-CardClick', {
        canDelete: @can('card_click_access') true @else false @endcan,
        deleteText: "{{ trans('global.datatables.delete') }}",
        zeroSelectedText: "{{ trans('global.datatables.zero_selected') }}",
        confirmText: "{{ trans('global.areYouSure') }}",
        searchPlaceholder: 'Search card clicks...',
        infoText: 'Showing _START_–_END_ of _TOTAL_ clicks'
    });
});
</script>
@endsection