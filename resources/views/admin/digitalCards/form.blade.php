<form action="{{ $action }}" method="POST" enctype="multipart/form-data" id="cardForm">
    @csrf

    @if($method !== 'POST')
        @method($method)
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h3>Add images</h3>

    <div class="image-grid">
        <label class="upload-box">
            <input type="file" name="company_logo" hidden>
            <span>+</span>
            <p>Company Logo</p>
        </label>

        <label class="upload-box">
            <input type="file" name="profile_picture" id="profileInput" hidden>
            <span>+</span>
            <p>Profile Picture</p>
        </label>

        <label class="upload-box">
            <input type="file" name="cover_photo" hidden>
            <span>+</span>
            <p>Cover Photo</p>
        </label>
    </div>

    <h3>Brand color</h3>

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

    <div class="color-row">
        @foreach($colors as $color)
            <label class="color-item {{ $selectedColor == $color ? 'active' : '' }}"
                   style="background:{{ $color }}">
                <input type="radio"
                       name="brand_color"
                       value="{{ $color }}"
                       {{ $selectedColor == $color ? 'checked' : '' }}>
            </label>
        @endforeach
    </div>

    <h3>Add details</h3>

    <div class="form-section-title">Owner</div>

    <div class="row g-3">
        <div class="col-md-6">
            <select name="user_id" class="form-control">
                @foreach($users as $id => $name)
                    <option value="{{ $id }}" {{ old('user_id', $digitalCard->user_id ?? '') == $id ? 'selected' : '' }}>
                        {{ $name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="form-section-title">Personal</div>

    <div class="detail-grid">
        <div class="field-pill">
            <i class="bi bi-person"></i>
            <input type="text" name="name" id="nameInput" placeholder="Your Name"
                   value="{{ old('name', $digitalCard->name ?? '') }}" required>
        </div>

        <div class="field-pill">
            <i class="bi bi-briefcase"></i>
            <input type="text" name="title" id="titleInput" placeholder="Your Title"
                   value="{{ old('title', $digitalCard->title ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-people"></i>
            <input type="text" name="department" placeholder="Department"
                   value="{{ old('department', $digitalCard->department ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-building"></i>
            <input type="text" name="company_name" id="companyInput" placeholder="Company name"
                   value="{{ old('company_name', $digitalCard->company_name ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-award"></i>
            <input type="text" name="accreditations" placeholder="Accreditations"
                   value="{{ old('accreditations', $digitalCard->accreditations ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-type-h1"></i>
            <input type="text" name="headline" placeholder="Headline"
                   value="{{ old('headline', $digitalCard->headline ?? '') }}">
        </div>
    </div>

    <div class="form-section-title">General</div>

    <div class="detail-grid">
        <div class="field-pill">
            <i class="bi bi-envelope"></i>
            <input type="email" name="email" placeholder="Email"
                   value="{{ old('email', $digitalCard->email ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-telephone"></i>
            <input type="text" name="phone" placeholder="Phone"
                   value="{{ old('phone', $digitalCard->phone ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-globe"></i>
            <input type="text" name="company_url" placeholder="Company URL"
                   value="{{ old('company_url', $digitalCard->company_url ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-link-45deg"></i>
            <input type="text" name="custom_link" placeholder="Link"
                   value="{{ old('custom_link', $digitalCard->custom_link ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-geo-alt"></i>
            <input type="text" name="address" placeholder="Address"
                   value="{{ old('address', $digitalCard->address ?? '') }}">
        </div>
    </div>

    <div class="form-section-title">Social</div>

    <div class="detail-grid">
        <div class="field-pill">
            <i class="bi bi-twitter-x"></i>
            <input type="text" name="x_link" placeholder="X"
                   value="{{ old('x_link', $digitalCard->x_link ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-instagram"></i>
            <input type="text" name="instagram" placeholder="Instagram"
                   value="{{ old('instagram', $digitalCard->instagram ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-at"></i>
            <input type="text" name="threads" placeholder="Threads"
                   value="{{ old('threads', $digitalCard->threads ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-linkedin"></i>
            <input type="text" name="linkedin" placeholder="LinkedIn"
                   value="{{ old('linkedin', $digitalCard->linkedin ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-facebook"></i>
            <input type="text" name="facebook" placeholder="Facebook"
                   value="{{ old('facebook', $digitalCard->facebook ?? '') }}">
        </div>

        <div class="field-pill">
            <i class="bi bi-youtube"></i>
            <input type="text" name="youtube" placeholder="YouTube"
                   value="{{ old('youtube', $digitalCard->youtube ?? '') }}">
        </div>
    </div>

    <div class="mt-4">
        <label>
            <input type="checkbox" name="is_active" value="1"
                   {{ old('is_active', $digitalCard->is_active ?? 1) ? 'checked' : '' }}>
            Active
        </label>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-save">Save Card</button>
        <a href="{{ route('admin.digital-cards.index') }}" class="btn-cancel">Cancel</a>
    </div>
</form>