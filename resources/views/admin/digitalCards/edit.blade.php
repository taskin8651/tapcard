@extends('layouts.admin')

@section('page-title', 'Edit Digital Card')

@section('content')

<div class="admin-page-head">
    <div>
        <a href="{{ route('admin.digital-cards.index') }}" class="admin-back-link">
            ← {{ trans('global.back_to_list') }}
        </a>

        <h2 class="admin-page-title">
            Edit Digital Card
        </h2>

        <p class="admin-page-subtitle">
            Update digital business card profile, links, images and status
        </p>
    </div>

    <div>
        <a href="{{ route('card.public.show', $digitalCard->slug) }}" target="_blank" class="btn-primary">
            <i class="fas fa-external-link-alt"></i>
            Open Public Card
        </a>
    </div>
</div>

<form method="POST"
      action="{{ route('admin.digital-cards.update', $digitalCard->id) }}"
      enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="admin-form-grid">

        {{-- BASIC INFORMATION --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fas fa-id-card"></i>
                </div>

                <div>
                    <p class="form-card-title">Card Information</p>
                    <p class="form-card-subtitle">Basic profile and business details</p>
                </div>
            </div>

            <div class="form-card-body">

                <div class="field-group">
                    <label class="field-label" for="user_id">
                        Owner User
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-user-shield icon"></i>

                        <select name="user_id"
                                id="user_id"
                                class="field-input {{ $errors->has('user_id') ? 'error' : '' }}">
                            @foreach($users as $id => $name)
                                <option value="{{ $id }}"
                                    {{ old('user_id', $digitalCard->user_id) == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @if($errors->has('user_id'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('user_id') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="name">
                        Name <span class="req">*</span>
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-user icon"></i>

                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $digitalCard->name) }}"
                               required
                               placeholder="Enter full name"
                               class="field-input {{ $errors->has('name') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('name'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('name') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="title">
                        Title / Designation
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-briefcase icon"></i>

                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title', $digitalCard->title) }}"
                               placeholder="Founder, Director, Manager"
                               class="field-input {{ $errors->has('title') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('title'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('title') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="department">
                        Department
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-users-cog icon"></i>

                        <input type="text"
                               name="department"
                               id="department"
                               value="{{ old('department', $digitalCard->department) }}"
                               placeholder="Sales, Marketing, Operations"
                               class="field-input {{ $errors->has('department') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('department'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('department') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="company_name">
                        Company Name
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-building icon"></i>

                        <input type="text"
                               name="company_name"
                               id="company_name"
                               value="{{ old('company_name', $digitalCard->company_name) }}"
                               placeholder="Enter company name"
                               class="field-input {{ $errors->has('company_name') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('company_name'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('company_name') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="accreditations">
                        Accreditations
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-award icon"></i>

                        <input type="text"
                               name="accreditations"
                               id="accreditations"
                               value="{{ old('accreditations', $digitalCard->accreditations) }}"
                               placeholder="MBA, PhD, Certified Consultant"
                               class="field-input {{ $errors->has('accreditations') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('accreditations'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('accreditations') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="headline">
                        Headline
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-heading icon"></i>

                        <input type="text"
                               name="headline"
                               id="headline"
                               value="{{ old('headline', $digitalCard->headline) }}"
                               placeholder="Short professional introduction"
                               class="field-input {{ $errors->has('headline') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('headline'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('headline') }}
                        </p>
                    @endif
                </div>

            </div>
        </div>

        {{-- CONTACT INFORMATION --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fas fa-address-book"></i>
                </div>

                <div>
                    <p class="form-card-title">Contact Information</p>
                    <p class="form-card-subtitle">Phone, email, website and address</p>
                </div>
            </div>

            <div class="form-card-body">

                <div class="field-group">
                    <label class="field-label" for="email">
                        Email
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-envelope icon"></i>

                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', $digitalCard->email) }}"
                               placeholder="user@example.com"
                               class="field-input {{ $errors->has('email') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('email'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('email') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="phone">
                        Phone
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-phone-alt icon"></i>

                        <input type="text"
                               name="phone"
                               id="phone"
                               value="{{ old('phone', $digitalCard->phone) }}"
                               placeholder="+91 9876543210"
                               class="field-input {{ $errors->has('phone') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('phone'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('phone') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="company_url">
                        Company URL
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-globe icon"></i>

                        <input type="text"
                               name="company_url"
                               id="company_url"
                               value="{{ old('company_url', $digitalCard->company_url) }}"
                               placeholder="https://example.com"
                               class="field-input {{ $errors->has('company_url') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('company_url'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('company_url') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="custom_link">
                        Custom Link
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-link icon"></i>

                        <input type="text"
                               name="custom_link"
                               id="custom_link"
                               value="{{ old('custom_link', $digitalCard->custom_link) }}"
                               placeholder="Portfolio, booking link, payment link"
                               class="field-input {{ $errors->has('custom_link') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('custom_link'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('custom_link') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="address">
                        Address
                    </label>

                    <div class="input-icon-wrap">
                        <i class="fas fa-map-marker-alt icon"></i>

                        <textarea name="address"
                                  id="address"
                                  rows="4"
                                  placeholder="Enter full address"
                                  class="field-input {{ $errors->has('address') ? 'error' : '' }}">{{ old('address', $digitalCard->address) }}</textarea>
                    </div>

                    @if($errors->has('address'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('address') }}
                        </p>
                    @endif
                </div>

            </div>
        </div>

        {{-- IMAGE UPLOAD --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fas fa-images"></i>
                </div>

                <div>
                    <p class="form-card-title">Card Images</p>
                    <p class="form-card-subtitle">Upload logo, profile picture and cover photo</p>
                </div>
            </div>

            <div class="form-card-body">

                <div class="field-group">
                    <label class="field-label" for="company_logo">
                        Company Logo
                    </label>

                    @if($digitalCard->company_logo)
                        <div class="image-preview-box">
                            <img src="{{ asset('storage/' . $digitalCard->company_logo) }}" alt="Company Logo">
                            <span>Current Logo</span>
                        </div>
                    @endif

                    <div class="input-icon-wrap">
                        <i class="fas fa-image icon"></i>

                        <input type="file"
                               name="company_logo"
                               id="company_logo"
                               class="field-input {{ $errors->has('company_logo') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('company_logo'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('company_logo') }}
                        </p>
                    @else
                        <p class="field-hint">Leave blank to keep existing logo.</p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="profile_picture">
                        Profile Picture
                    </label>

                    @if($digitalCard->profile_picture)
                        <div class="image-preview-box">
                            <img src="{{ asset('storage/' . $digitalCard->profile_picture) }}" alt="Profile Picture">
                            <span>Current Profile Picture</span>
                        </div>
                    @endif

                    <div class="input-icon-wrap">
                        <i class="fas fa-user-circle icon"></i>

                        <input type="file"
                               name="profile_picture"
                               id="profile_picture"
                               class="field-input {{ $errors->has('profile_picture') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('profile_picture'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('profile_picture') }}
                        </p>
                    @else
                        <p class="field-hint">Leave blank to keep existing profile picture.</p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label" for="cover_photo">
                        Cover Photo
                    </label>

                    @if($digitalCard->cover_photo)
                        <div class="image-preview-box cover-preview">
                            <img src="{{ asset('storage/' . $digitalCard->cover_photo) }}" alt="Cover Photo">
                            <span>Current Cover Photo</span>
                        </div>
                    @endif

                    <div class="input-icon-wrap">
                        <i class="fas fa-panorama icon"></i>

                        <input type="file"
                               name="cover_photo"
                               id="cover_photo"
                               class="field-input {{ $errors->has('cover_photo') ? 'error' : '' }}">
                    </div>

                    @if($errors->has('cover_photo'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('cover_photo') }}
                        </p>
                    @else
                        <p class="field-hint">Leave blank to keep existing cover photo.</p>
                    @endif
                </div>

            </div>
        </div>

        {{-- BRAND SETTINGS --}}
        <div class="form-card">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fas fa-palette"></i>
                </div>

                <div>
                    <p class="form-card-title">Brand Settings</p>
                    <p class="form-card-subtitle">Theme color and card status</p>
                </div>
            </div>

            <div class="form-card-body">

                @php
                    $colors = [
                        '#ec4899',
                        '#ef4444',
                        '#f59e0b',
                        '#facc15',
                        '#b99042',
                        '#22c55e',
                        '#10b981',
                        '#06b6d4',
                        '#3da5ff',
                        '#2563eb',
                        '#7c3aed',
                        '#db2777',
                        '#111111',
                        '#9ca3af'
                    ];

                    $selectedColor = old('brand_color', $digitalCard->brand_color ?? '#3da5ff');
                @endphp

                <div class="field-group">
                    <label class="field-label">
                        Brand Color
                    </label>

                    <div class="brand-color-grid">
                        @foreach($colors as $color)
                            <label class="brand-color-item {{ $selectedColor == $color ? 'active' : '' }}"
                                   style="background: {{ $color }};">
                                <input type="radio"
                                       name="brand_color"
                                       value="{{ $color }}"
                                       {{ $selectedColor == $color ? 'checked' : '' }}>
                            </label>
                        @endforeach
                    </div>

                    @if($errors->has('brand_color'))
                        <p class="field-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first('brand_color') }}
                        </p>
                    @endif
                </div>

                <div class="field-group">
                    <label class="field-label">
                        Card Status
                    </label>

                    <label class="role-checkbox-item {{ old('is_active', $digitalCard->is_active) ? 'checked' : '' }}" style="max-width:220px;">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               class="role-checkbox"
                               {{ old('is_active', $digitalCard->is_active) ? 'checked' : '' }}>

                        <div class="check-icon"></div>

                        <span class="checkbox-text">Active</span>
                    </label>

                    <p class="field-hint">
                        Active card will be visible on public profile link.
                    </p>
                </div>

                <div class="form-info-box">
                    <p>
                        <i class="fas fa-info-circle"></i>
                        Current public profile slug:
                        <strong>{{ $digitalCard->slug }}</strong>
                    </p>
                </div>

            </div>
        </div>

        {{-- SOCIAL LINKS --}}
        <div class="form-card" style="grid-column: 1 / -1;">
            <div class="form-card-header">
                <div class="form-card-icon">
                    <i class="fas fa-share-alt"></i>
                </div>

                <div>
                    <p class="form-card-title">Social Links</p>
                    <p class="form-card-subtitle">Add social media and online profile links</p>
                </div>
            </div>

            <div class="form-card-body">
                <div class="admin-form-grid" style="grid-template-columns: repeat(2, minmax(0, 1fr));">

                    <div class="field-group">
                        <label class="field-label" for="linkedin">
                            LinkedIn
                        </label>

                        <div class="input-icon-wrap">
                            <i class="fab fa-linkedin icon"></i>

                            <input type="text"
                                   name="linkedin"
                                   id="linkedin"
                                   value="{{ old('linkedin', $digitalCard->linkedin) }}"
                                   placeholder="https://linkedin.com/in/username"
                                   class="field-input {{ $errors->has('linkedin') ? 'error' : '' }}">
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="instagram">
                            Instagram
                        </label>

                        <div class="input-icon-wrap">
                            <i class="fab fa-instagram icon"></i>

                            <input type="text"
                                   name="instagram"
                                   id="instagram"
                                   value="{{ old('instagram', $digitalCard->instagram) }}"
                                   placeholder="https://instagram.com/username"
                                   class="field-input {{ $errors->has('instagram') ? 'error' : '' }}">
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="facebook">
                            Facebook
                        </label>

                        <div class="input-icon-wrap">
                            <i class="fab fa-facebook icon"></i>

                            <input type="text"
                                   name="facebook"
                                   id="facebook"
                                   value="{{ old('facebook', $digitalCard->facebook) }}"
                                   placeholder="https://facebook.com/username"
                                   class="field-input {{ $errors->has('facebook') ? 'error' : '' }}">
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="youtube">
                            YouTube
                        </label>

                        <div class="input-icon-wrap">
                            <i class="fab fa-youtube icon"></i>

                            <input type="text"
                                   name="youtube"
                                   id="youtube"
                                   value="{{ old('youtube', $digitalCard->youtube) }}"
                                   placeholder="https://youtube.com/@channel"
                                   class="field-input {{ $errors->has('youtube') ? 'error' : '' }}">
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="x_link">
                            X / Twitter
                        </label>

                        <div class="input-icon-wrap">
                            <i class="fab fa-twitter icon"></i>

                            <input type="text"
                                   name="x_link"
                                   id="x_link"
                                   value="{{ old('x_link', $digitalCard->x_link) }}"
                                   placeholder="https://x.com/username"
                                   class="field-input {{ $errors->has('x_link') ? 'error' : '' }}">
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="threads">
                            Threads
                        </label>

                        <div class="input-icon-wrap">
                            <i class="fas fa-at icon"></i>

                            <input type="text"
                                   name="threads"
                                   id="threads"
                                   value="{{ old('threads', $digitalCard->threads) }}"
                                   placeholder="https://threads.net/@username"
                                   class="field-input {{ $errors->has('threads') ? 'error' : '' }}">
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <div class="form-actions">
        <button type="submit" class="btn-primary">
            <i class="fas fa-check"></i>
            {{ trans('global.save') }}
        </button>

        <a href="{{ route('admin.digital-cards.index') }}" class="btn-ghost">
            {{ trans('global.cancel') }}
        </a>
    </div>

</form>

@endsection

@section('styles')
@parent
<style>
    .brand-color-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .brand-color-item {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        cursor: pointer;
        border: 2px solid #fff;
        box-shadow: 0 0 0 1px #e5e7eb;
        position: relative;
    }

    .brand-color-item input {
        display: none;
    }

    .brand-color-item.active {
        box-shadow: 0 0 0 3px #111827;
    }

    .brand-color-item.active::after {
        content: '✓';
        color: #fff;
        font-size: 13px;
        font-weight: 900;
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        text-shadow: 0 1px 2px rgba(0,0,0,.35);
    }

    .image-preview-box {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        padding: 10px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
    }

    .image-preview-box img {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        object-fit: cover;
        background: #fff;
    }

    .image-preview-box span {
        font-size: 13px;
        color: #475569;
        font-weight: 600;
    }

    .cover-preview img {
        width: 100px;
        height: 54px;
        border-radius: 12px;
    }

    @media(max-width: 768px) {
        .admin-form-grid[style] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection

@section('scripts')
@parent
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.brand-color-item input').forEach(function (input) {
        input.addEventListener('change', function () {
            document.querySelectorAll('.brand-color-item').forEach(function (item) {
                item.classList.remove('active');
            });

            this.closest('.brand-color-item').classList.add('active');
        });
    });

    document.querySelectorAll('.role-checkbox-item input[type="checkbox"]').forEach(function (input) {
        input.addEventListener('change', function () {
            if (this.checked) {
                this.closest('.role-checkbox-item').classList.add('checked');
            } else {
                this.closest('.role-checkbox-item').classList.remove('checked');
            }
        });
    });
});
</script>
@endsection