<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>In nhãn {{ $lot->code }} | vCraft</title>
    @vite(['resources/css/app.css', 'resources/css/pages/qr-print.css', 'resources/js/pages/artisan-lots.js'])
</head>
<body class="qr-print-page">
    <header class="qr-print-toolbar">
        <div>
            <strong>12 nhãn · {{ $lot->code }}</strong>
            <p>Kiểm tra máy in đang chọn khổ A4 trước khi in.</p>
        </div>
        <button class="btn" type="button" data-print-labels>In nhãn</button>
    </header>

    <main class="qr-label-sheet" aria-label="Nhãn QR lô {{ $lot->code }}">
        @for ($label = 1; $label <= 12; $label++)
            <article class="qr-label">
                <img src="{{ $qrDataUri }}" alt="Mã QR lô {{ $lot->code }}">
                <strong>{{ $lot->code }}</strong>
                <span>{{ $lot->name }}</span>
                <small>{{ $lot->workshop->name }}</small>
            </article>
        @endfor
    </main>
</body>
</html>
