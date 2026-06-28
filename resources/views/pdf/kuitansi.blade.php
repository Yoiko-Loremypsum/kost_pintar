<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kuitansi Pembayaran</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        .title { font-size: 24px; font-weight: bold; margin: 0; }
        .subtitle { font-size: 14px; color: #666; margin: 5px 0 0; }
        .row { width: 100%; margin-bottom: 20px; }
        .col-left { width: 50%; float: left; }
        .col-right { width: 50%; float: right; text-align: right; }
        .clear { clear: both; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table th, .table td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        .table th { background-color: #f9f9f9; }
        .text-right { text-align: right !important; }
        .total-row { font-weight: bold; font-size: 18px; }
        .footer { text-align: right; margin-top: 50px; }
        .signature-box { display: inline-block; text-align: center; width: 200px; }
        .signature-line { border-bottom: 1px solid #333; margin-top: 50px; margin-bottom: 5px; }
        .status-badge { display: inline-block; padding: 5px 15px; background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; font-weight: bold; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">KUITANSI PEMBAYARAN KOS</h1>
        <p class="subtitle">Bukti Pembayaran Sah KostPintar</p>
    </div>

    <div class="row">
        <div class="col-left">
            <strong>Diterima dari:</strong><br>
            {{ $tagihan->penghuni->nama }}<br>
            {{ $tagihan->penghuni->nomor_hp }}<br>
            Kamar No. {{ $tagihan->penghuni->kamar->nomor_kamar }}
        </div>
        <div class="col-right">
            <strong>Nomor Tagihan:</strong> #INV-{{ str_pad($tagihan->id, 5, '0', STR_PAD_LEFT) }}<br>
            <strong>Tanggal Lunas:</strong> {{ $tagihan->tanggal_lunas->format('d F Y') }}<br>
            <strong>Periode:</strong> {{ $tagihan->bulan }} {{ $tagihan->tahun }}
        </div>
        <div class="clear"></div>
    </div>

    <div style="margin-bottom: 20px; text-align: center;">
        <div class="status-badge">LUNAS</div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Sewa Kamar Dasar (Bulan {{ $tagihan->bulan }} {{ $tagihan->tahun }})</td>
                <td class="text-right">{{ $tagihan->harga_dasar_formatted }}</td>
            </tr>
            @if($tagihan->penghuni->alat_tambahan && count($tagihan->penghuni->alat_tambahan) > 0)
                @foreach($tagihan->penghuni->alat_tambahan as $alat)
                <tr>
                    <td style="padding-left: 30px; color: #555;">- {{ $alat['nama'] }}</td>
                    <td class="text-right" style="color: #555;">Rp {{ number_format($alat['biaya'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            @endif
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td class="text-right">Total Dibayar:</td>
                <td class="text-right">{{ $tagihan->total_tagihan_formatted }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <div class="signature-box">
            <p style="margin: 0;">Mengetahui,</p>
            <p style="margin: 0;">Pengelola KostPintar</p>
            <div class="signature-line"></div>
            <p style="margin: 0; font-weight: bold;">( Administrator )</p>
        </div>
    </div>
</body>
</html>
