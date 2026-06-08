@extends('layouts.admin')

@section('page-title', 'Card Leads')

@section('content')

<div class="admin-page-head">
    <div>
        <h2 class="admin-page-title">Card Leads</h2>
        <p class="admin-page-subtitle">
            Manage contact exchange enquiries received from digital card profiles
        </p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <p class="stat-label">Total Leads</p>
        <p class="stat-value">{{ $cardLeads->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">With Email</p>
        <p class="stat-value">{{ $cardLeads->whereNotNull('email')->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">With Phone</p>
        <p class="stat-value">{{ $cardLeads->whereNotNull('phone')->count() }}</p>
    </div>

    <div class="stat-card">
        <p class="stat-label">Added Today</p>
        <p class="stat-value">{{ $cardLeads->where('created_at', '>=', now()->startOfDay())->count() }}</p>
    </div>
</div>

<div class="page-card">
    <div class="page-card-header">
        <p class="page-card-title">All Card Leads</p>

        <span class="page-card-note">
            <i class="fas fa-info-circle"></i>
            Leads are submitted from public card exchange form
        </span>
    </div>

    <div class="page-card-table">
        <table class="min-w-full datatable datatable-CardLead">
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th>ID</th>
                    <th>Lead</th>
                    <th>Card</th>
                    <th>Contact</th>
                    <th>IP Address</th>
                    <th>Date</th>
                    <th style="text-align:right;">{{ trans('global.actions') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach($cardLeads as $lead)
                    <tr data-entry-id="{{ $lead->id }}">
                        <td></td>

                        <td>
                            <span class="id-text">#{{ $lead->id }}</span>
                        </td>

                        <td>
                            <div class="inline-flex-center">
                                @php
                                    $leadName = $lead->name ?: 'Guest Lead';
                                    $colors = ['#4F46E5','#0EA5E9','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6'];
                                    $color  = $colors[$lead->id % count($colors)];
                                @endphp

                                <div class="avatar-circle" style="background: {{ $color }};">
                                    {{ strtoupper(substr($leadName, 0, 1)) }}
                                </div>

                                <div>
                                    <p class="table-main-text">{{ $leadName }}</p>
                                    <p class="table-sub-text">{{ \Illuminate\Support\Str::limit($lead->message ?? 'No message', 35) }}</p>
                                </div>
                            </div>
                        </td>

                        <td>
                            @if($lead->digitalCard)
                                <p class="table-main-text">{{ $lead->digitalCard->name }}</p>
                                <p class="table-sub-text">{{ $lead->digitalCard->company_name ?? 'Digital Card' }}</p>
                            @else
                                <span style="font-size:12px; color:#94A3B8;">—</span>
                            @endif
                        </td>

                        <td>
                            <p class="table-main-text">{{ $lead->phone ?? 'No phone' }}</p>
                            <p class="table-sub-text">{{ $lead->email ?? 'No email' }}</p>
                        </td>

                        <td style="color:#475569;">
                            {{ $lead->ip_address ?? '-' }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="status-dot status-success"></span>
                                <span style="font-size:12.5px; color:#374151;">
                                    {{ $lead->created_at ? $lead->created_at->format('d M Y h:i A') : '-' }}
                                </span>
                            </div>
                        </td>

                        <td>
                            <div class="action-row">
                                @can('card_lead_access')
                                    <a href="{{ route('admin.card-leads.show', $lead->id) }}" class="btn-outline">
                                        <i class="fas fa-eye"></i>
                                        View
                                    </a>
                                @endcan

                                @can('card_lead_access')
                                    <form action="{{ route('admin.card-leads.destroy', $lead->id) }}"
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
    initAdminDataTable('.datatable-CardLead', {
        canDelete: @can('card_lead_access') true @else false @endcan,
        deleteText: "{{ trans('global.datatables.delete') }}",
        zeroSelectedText: "{{ trans('global.datatables.zero_selected') }}",
        confirmText: "{{ trans('global.areYouSure') }}",
        searchPlaceholder: 'Search card leads...',
        infoText: 'Showing _START_–_END_ of _TOTAL_ leads'
    });
});
</script>
@endsection