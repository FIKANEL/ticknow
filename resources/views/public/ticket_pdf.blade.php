<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>E-Ticket - {{ $booking->booking_code }}</title>
    <style>
        body { font-family: sans-serif; color: #333; line-height: 1.5; }
        .ticket { border: 1px solid #ccc; width: 100%; max-width: 600px; margin: 0 auto; }
        .header { background: #0d9488; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .movie-title { font-size: 24px; font-weight: bold; margin-bottom: 10px; text-align: center; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 8px 0; border-bottom: 1px solid #eee; }
        .label { color: #888; font-size: 12px; text-transform: uppercase; }
        .value { font-weight: bold; }
        .footer { text-align: center; padding: 20px; border-top: 1px dashed #ccc; }
        .qr { margin-top: 20px; }
        .code { font-size: 20px; font-weight: bold; color: #0d9488; letter-spacing: 2px; }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>TICKNOW Cinema 21</h1>
            <p>Official E-Ticket</p>
        </div>
        <div class="content">
            <div class="movie-title">{{ $booking->showtime->movie->title }}</div>
            
            <table class="info-table">
                <tr>
                    <td>
                        <div class="label">Bioskop</div>
                        <div class="value">{{ $booking->showtime->studio->cinema->name }}</div>
                    </td>
                    <td>
                        <div class="label">Studio</div>
                        <div class="value">{{ $booking->showtime->studio->name }}</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="label">Tanggal</div>
                        <div class="value">{{ $booking->showtime->show_date->format('d M Y') }}</div>
                    </td>
                    <td>
                        <div class="label">Jam</div>
                        <div class="value">{{ \Carbon\Carbon::parse($booking->showtime->show_time)->format('H:i') }} WIB</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="label">Kursi</div>
                        <div class="value">{{ implode(', ', $booking->seats) }}</div>
                    </td>
                    <td>
                        <div class="label">Jumlah</div>
                        <div class="value">{{ $booking->seat_count }} tiket</div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="label">Nama Pemesan</div>
                        <div class="value">{{ $booking->user->name }}</div>
                    </td>
                    <td>
                        <div class="label">Total Bayar</div>
                        <div class="value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                    </td>
                </tr>
            </table>

            <div class="footer">
                <div class="code">{{ $booking->booking_code }}</div>
                <div class="qr">
                    {{-- Note: QR Code in PDF might need to be rendered as an image --}}
                    <img src="data:image/svg+xml;base64, {!! base64_encode(QrCode::format('svg')->size(150)->generate($booking->booking_code)) !!} ">
                </div>
                <p style="font-size: 10px; color: #888; margin-top: 15px;">
                    Simpan E-Ticket ini di ponsel Anda atau cetak untuk ditunjukkan kepada petugas bioskop.
                    <br>&copy; {{ date('Y') }} TICKNOW Cinema 21 - Kelompok 5 UAS SIM
                </p>
            </div>
        </div>
    </div>
</body>
</html>
