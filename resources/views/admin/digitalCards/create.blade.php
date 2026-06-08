@extends('layouts.admin')

@section('content')
<div class="tapcard-page">

    <div class="tapcard-left">
        <div class="tapcard-header">
            <strong>Tapcard</strong>
            <span>1 card</span>
        </div>

        <div class="phone-preview">
            <div class="phone-cover" id="previewCover" style="background:#3da5ff;"></div>

            <div class="phone-profile">
                <div class="phone-avatar">
                    <img id="previewProfileImg" src="" alt="">
                    <span id="avatarIcon">👤</span>
                </div>

                <h3 id="previewName">Your Name</h3>
                <p id="previewTitle">Your Title</p>
                <small id="previewCompany"></small>
            </div>
        </div>
    </div>

    <div class="tapcard-right">
        <h1>Create your first card</h1>
        <p class="sub-text">Ready to design your card? Pick a field below to get started!</p>

        @include('admin.digitalCards.form', [
            'action' => route('admin.digital-cards.store'),
            'method' => 'POST',
            'digitalCard' => null,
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