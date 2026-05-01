<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pembayaran {{ $pembayaran->nomor_kwitansi }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 32px; }
        .receipt { max-width: 760px; margin: auto; border: 1px solid #9ca3af; padding: 28px; }
        .title { text-align: center; font-size: 20px; font-weight: 800; }
        .muted { color: #6b7280; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 8px 0; border-bottom: 1px dashed #d1d5db; }
        .right { text-align: right; }
        @media print { .no-print { display:none } body { margin: 12mm; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()" style="float:right;padding:8px 14px">Print / Save PDF</button>
    <div class="receipt">
        <div class="title">BUKTI PEMBAYARAN SISKA</div>
        <div class="muted" style="text-align:center">Nomor: {{ $pembayaran->nomor_kwitansi }}</div>
        <table>
            <tr><td>Nama Siswa</td><td class="right"><strong>{{ $pembayaran->tagihan->siswa->nama_lengkap ?? '-' }}</strong></td></tr>
            <tr><td>Kelas</td><td class="right">{{ $pembayaran->tagihan->kelas->nama_kelas ?? '-' }}</td></tr>
            <tr><td>Jenis Tagihan</td><td class="right">{{ $pembayaran->tagihan->jenisTagihan->nama_tagihan ?? '-' }}</td></tr>
            <tr><td>Periode</td><td class="right">{{ optional($pembayaran->tagihan->periode_bulan)->translatedFormat('F Y') ?: '-' }}</td></tr>
            <tr><td>Tanggal Bayar</td><td class="right">{{ $pembayaran->tanggal_bayar }}</td></tr>
            <tr><td>Metode</td><td class="right">{{ $pembayaran->metode }}</td></tr>
            <tr><td>Nominal Bayar</td><td class="right"><strong>Rp {{ number_format($pembayaran->nominal_bayar,0,',','.') }}</strong></td></tr>
            <tr><td>Status Tagihan</td><td class="right">{{ strtoupper(str_replace('_', ' ', $pembayaran->tagihan->status)) }}</td></tr>
        </table>
        <div style="margin-top:48px;text-align:right">
            Bendahara<br><br><br>
            <strong>SISKA</strong>
        </div>
    </div>
</body>
</html>
