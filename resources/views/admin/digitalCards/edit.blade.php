@extends('layouts.admin')

@section('content')
<div class="tapcard-page">

    <div class="tapcard-left">
        <div class="tapcard-header">
            <strong>Tapcard</strong>
            <span>1 card</span>
        </div>

        <div class="phone-preview">
            <div class="phone-cover" id="previewCover" style="background:{{ $digitalCard->brand_color ?? '#3da5ff' }};"></div>

            <div class="phone-profile">
                <div class="phone-avatar">
                    @if($digitalCard->profile_picture)
                        <img id="previewProfileImg" src="{{ asset('storage/' . $digitalCard->profile_picture) }}" alt="">
                        <span id="avatarIcon" style="display:none;">👤</span>
                    @else
                        <img id="previewProfileImg" src="" alt="">
                        <span id="avatarIcon">👤</span>
                    @endif
                </div>

                <h3 id="previewName">{{ $digitalCard->name ?? 'Your Name' }}</h3>
                <p id="previewTitle">{{ $digitalCard->title ?? 'Your Title' }}</p>
                <small id="previewCompany">{{ $digitalCard->company_name }}</small>
            </div>
        </div>
    </div>

    <div class="tapcard-right">
        <h1>Edit digital card</h1>
        <p class="sub-text">Update card details, colors and images.</p>

        @include('admin.digitalCards.form', [
            'action' => route('admin.digital-cards.update', $digitalCard->id),
            'method' => 'PUT',
            'digitalCard' => $digitalCard,
            'users' => $users
        ])
    </div>

</div>
@endsection

@section('styles')
@include('admin.digitalCards.partials.style')
@endsection

@section('scripts')
@include('admin.digitalCards.partials.script')
@endsection