@extends('layouts.admin')

@section('page-title', 'Card Views')

@section('content')

<div class="admin-page-head">
    <div>
        <h2 class="admin-page-title">Card Views</h2>
        <p class="admin-page-subtitle">
            Monitor public digital card profile visits and visitor details
        </p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <p class="stat-label">Total Views</p>
        <p class="stat-value">{{ $cardViews->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Unique IPs</p>
        <p class="stat-value">{{ $cardViews->pluck('ip_address')->filter()->unique()->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">With Referer</p>
        <p class="stat-value">{{ $cardViews->whereNotNull('referer')->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Today Views</p>
        <p class="stat-value">{{ $cardViews->where('created_at', '>=', now()->startOfDay())->count() }}</p>
    </div>
</div>

<div class="page-card">
    <div class="page-card-header">
        <p class="page-card-title">All Card Views</p>

        <span class="page-card-note">
            <i class="fas fa-info-circle"></i>
            Views are tracked whenever a public card opens
        </span>
    </div>

    <div class="page-card-table">
        <table class="min-w-full datatable datatable-CardView">
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th>ID</th>
                    <th>Card</th>
                    <th>IP Address</th>
                    <th>User Agent</th>
                    <th>Referer</th>
                    <th>Date</th>
                    <th style="text-align:right;">{{ trans('global.actions') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach($cardViews as $view)
                    <tr data-entry-id="{{ $view->id }}">
                        <td></td>

                        <td>
                            <span class="id-text">#{{ $view->id }}</span>
                        </td>

                        <td>
                            @if($view->digitalCard)
                                <div class="inline-flex-center">
                                    @if($view->digitalCard->profile_picture)
                                        <img src="{{ asset('storage/' . $view->digitalCard->profile_picture) }}"
                                             class="avatar-circle"
                                             style="object-fit:cover;"
                                             alt="{{ $view->digitalCard->name }}">
                                    @else
                                        @php
                                            $colors = ['#4F46E5','#0EA5E9','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6'];
                                            $color  = $colors[$view->digitalCard->id % count($colors)];
                                        @endphp

                                        <div class="avatar-circle" style="background: {{ $color }};">
                                            {{ strtoupper(substr($view->digitalCard->name, 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="table-main-text">{{ $view->digitalCard->name }}</p>
                                        <p class="table-sub-text">{{ $view->digitalCard->company_name ?? 'Digital Card' }}</p>
                                    </div>
                                </div>
                            @else
                                <span style="font-size:12px; color:#94A3B8;">—</span>
                            @endif
                        </td>

                        <td style="color:#475569;">
                            {{ $view->ip_address ?? '-' }}
                        </td>

                        <td style="max-width:260px;color:#475569;">
                            {{ \Illuminate\Support\Str::limit($view->user_agent ?? '-', 80) }}
                        </td>

                        <td style="max-width:220px;color:#475569;">
                            {{ \Illuminate\Support\Str::limit($view->referer ?? '-', 60) }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="status-dot status-success"></span>
                                <span style="font-size:12.5px; color:#374151;">
                                    {{ $view->created_at ? $view->created_at->format('d M Y h:i A') : '-' }}
                                </span>
                            </div>
                        </td>

                        <td>
                            <div class="action-row">
                                @can('card_view_access')
                                    <a href="{{ route('admin.card-views.show', $view->id) }}" class="btn-outline">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>
                                @endcan

                                @can('card_view_access')
                                    <form action="{{ route('admin.card-views.destroy', $view->id) }}"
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
    initAdminDataTable('.datatable-CardView', {
        canDelete: @can('card_view_access') true @else false @endcan,
        deleteText: "{{ trans('global.datatables.delete') }}",
        zeroSelectedText: "{{ trans('global.datatables.zero_selected') }}",
        confirmText: "{{ trans('global.areYouSure') }}",
        searchPlaceholder: 'Search card views...',
        infoText: 'Showing _START_–_END_ of _TOTAL_ views'
    });
});
</script>
@endsection