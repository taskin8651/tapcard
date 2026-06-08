@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>{{ $digitalCard->name }}</h4>

        <div>
            <a href="{{ route('card.public.show', $digitalCard->slug) }}" target="_blank" class="btn btn-success">
                Open Public Card
            </a>

            <a href="{{ route('admin.digital-cards.edit', $digitalCard->id) }}" class="btn btn-warning">
                Edit
            </a>
        </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Name</th>
                <td>{{ $digitalCard->name }}</td>
            </tr>
            <tr>
                <th>Title</th>
                <td>{{ $digitalCard->title }}</td>
            </tr>
            <tr>
                <th>Company</th>
                <td>{{ $digitalCard->company_name }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $digitalCard->email }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $digitalCard->phone }}</td>
            </tr>
            <tr>
                <th>Views</th>
                <td>{{ $digitalCard->views->count() }}</td>
            </tr>
            <tr>
                <th>Clicks</th>
                <td>{{ $digitalCard->clicks->count() }}</td>
            </tr>
            <tr>
                <th>Leads</th>
                <td>{{ $digitalCard->leads->count() }}</td>
            </tr>
        </table>
    </div>
</div>
@endsection