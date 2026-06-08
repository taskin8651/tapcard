<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $card->name }} - Digital Card</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand: {{ $card->brand_color ?? '#3da5ff' }};
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f1e9;
            color: #111;
        }

        .public-card-wrap {
            max-width: 430px;
            margin: 0 auto;
            min-height: 100vh;
            background: #fff;
        }

        .cover {
            height: 190px;
            background: var(--brand);
            background-size: cover;
            background-position: center;
        }

        @if($card->cover_photo)
        .cover {
            background-image:
                linear-gradient(rgba(0,0,0,.10), rgba(0,0,0,.10)),
                url('{{ asset('storage/' . $card->cover_photo) }}');
        }
        @endif

        .profile {
            padding: 0 24px 24px;
            margin-top: -55px;
        }

        .avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 5px solid #fff;
            background: #eee;
            overflow: hidden;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        h1 {
            margin: 18px 0 4px;
            font-size: 28px;
        }

        .title {
            color: #555;
            margin-bottom: 4px;
        }

        .company {
            color: var(--brand);
            font-weight: 700;
        }

        .headline {
            margin-top: 16px;
            line-height: 1.6;
            color: #555;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            padding: 0 24px 24px;
        }

        .action-btn {
            border: 1px solid #eee;
            border-radius: 18px;
            padding: 16px;
            text-align: center;
            text-decoration: none;
            color: #111;
            font-weight: 700;
            background: #fafafa;
        }

        .action-btn i {
            display: block;
            font-size: 24px;
            color: var(--brand);
            margin-bottom: 8px;
        }

        .save-btn {
            display: block;
            margin: 0 24px 14px;
            padding: 15px;
            border-radius: 999px;
            text-align: center;
            text-decoration: none;
            color: #fff;
            background: var(--brand);
            font-weight: 800;
        }

        .info-list {
            padding: 0 24px 24px;
        }

        .info-list a,
        .info-list div {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            color: #111;
            text-decoration: none;
        }

        .info-list i {
            color: var(--brand);
            font-size: 20px;
        }

        .socials {
            display: flex;
            justify-content: center;
            gap: 12px;
            padding: 0 24px 24px;
        }

        .socials a {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #f2f2f2;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #111;
            text-decoration: none;
            font-size: 20px;
        }

        .lead-box {
            margin: 0 24px 30px;
            padding: 20px;
            border-radius: 20px;
            background: #f7f7f7;
        }

        .lead-box h3 {
            margin-top: 0;
        }

        .lead-box input,
        .lead-box textarea {
            width: 100%;
            margin-bottom: 10px;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 12px;
            box-sizing: border-box;
        }

        .lead-box button {
            width: 100%;
            border: 0;
            border-radius: 999px;
            background: #111;
            color: #fff;
            padding: 14px;
            font-weight: 800;
        }

        .alert-success {
            margin: 0 24px 20px;
            padding: 12px;
            border-radius: 12px;
            background: #dcfce7;
            color: #166534;
        }
    </style>
</head>

<body>

<div class="public-card-wrap">

    <div class="cover"></div>

    <div class="profile">
        <div class="avatar">
            @if($card->profile_picture)
                <img src="{{ asset('storage/' . $card->profile_picture) }}" alt="{{ $card->name }}">
            @endif
        </div>

        <h1>{{ $card->name }}</h1>

        @if($card->title)
            <div class="title">{{ $card->title }}</div>
        @endif

        @if($card->company_name)
            <div class="company">{{ $card->company_name }}</div>
        @endif

        @if($card->headline)
            <p class="headline">{{ $card->headline }}</p>
        @endif
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="action-grid">
        @if($card->phone)
            <a href="tel:{{ $card->phone }}" class="action-btn track-click" data-type="call">
                <i class="bi bi-telephone"></i>
                Call
            </a>

            <a href="https://wa.me/{{ preg_replace('/\D/', '', $card->phone) }}" target="_blank" class="action-btn track-click" data-type="whatsapp">
                <i class="bi bi-whatsapp"></i>
                WhatsApp
            </a>
        @endif

        @if($card->email)
            <a href="mailto:{{ $card->email }}" class="action-btn track-click" data-type="email">
                <i class="bi bi-envelope"></i>
                Email
            </a>
        @endif

        @if($card->company_url)
            <a href="{{ $card->company_url }}" target="_blank" class="action-btn track-click" data-type="website">
                <i class="bi bi-globe"></i>
                Website
            </a>
        @endif
    </div>

    <a href="{{ route('card.public.contact', $card->slug) }}" class="save-btn track-click" data-type="save_contact">
        <i class="bi bi-person-vcard"></i>
        Save Contact
    </a>

    <div class="info-list">
        @if($card->email)
            <a href="mailto:{{ $card->email }}" class="track-click" data-type="email">
                <i class="bi bi-envelope"></i>
                {{ $card->email }}
            </a>
        @endif

        @if($card->phone)
            <a href="tel:{{ $card->phone }}" class="track-click" data-type="call">
                <i class="bi bi-telephone"></i>
                {{ $card->phone }}
            </a>
        @endif

        @if($card->address)
            <div>
                <i class="bi bi-geo-alt"></i>
                {{ $card->address }}
            </div>
        @endif

        @if($card->custom_link)
            <a href="{{ $card->custom_link }}" target="_blank" class="track-click" data-type="custom_link">
                <i class="bi bi-link-45deg"></i>
                {{ $card->custom_link }}
            </a>
        @endif
    </div>

    <div class="socials">
        @if($card->linkedin)
            <a href="{{ $card->linkedin }}" target="_blank" class="track-click" data-type="linkedin">
                <i class="bi bi-linkedin"></i>
            </a>
        @endif

        @if($card->instagram)
            <a href="{{ $card->instagram }}" target="_blank" class="track-click" data-type="instagram">
                <i class="bi bi-instagram"></i>
            </a>
        @endif

        @if($card->facebook)
            <a href="{{ $card->facebook }}" target="_blank" class="track-click" data-type="facebook">
                <i class="bi bi-facebook"></i>
            </a>
        @endif

        @if($card->youtube)
            <a href="{{ $card->youtube }}" target="_blank" class="track-click" data-type="youtube">
                <i class="bi bi-youtube"></i>
            </a>
        @endif

        @if($card->x_link)
            <a href="{{ $card->x_link }}" target="_blank" class="track-click" data-type="x">
                <i class="bi bi-twitter-x"></i>
            </a>
        @endif

        @if($card->threads)
            <a href="{{ $card->threads }}" target="_blank" class="track-click" data-type="threads">
                <i class="bi bi-at"></i>
            </a>
        @endif
    </div>

    <div class="lead-box">
        <h3>Exchange Contact</h3>

        <form action="{{ route('card.public.lead', $card->slug) }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Your Name">
            <input type="text" name="phone" placeholder="Phone">
            <input type="email" name="email" placeholder="Email">
            <textarea name="message" rows="3" placeholder="Message"></textarea>

            <button type="submit">Submit</button>
        </form>
    </div>

</div>

<script>
document.querySelectorAll('.track-click').forEach(function (item) {
    item.addEventListener('click', function () {
        fetch("{{ route('card.public.click', $card->slug) }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                type: this.dataset.type
            })
        });
    });
});
</script>

</body>
</html>