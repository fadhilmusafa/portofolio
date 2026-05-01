<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rapor {{ $rapor->siswa->nama_lengkap ?? 'Siswa' }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 32px; }
        .center { text-align: center; }
        .muted { color: #4b5563; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th, td { border: 1px solid #9ca3af; padding: 7px; vertical-align: top; }
        th { background: #f3f4f6; }
        .no-border td { border: 0; padding: 3px 0; }
        .section { margin-top: 18px; font-weight: 700; }
        .signature { margin-top: 28px; display: grid; grid-template-columns: 1fr 1fr; gap: 48px; }
        .signature-box { min-height: 120px; text-align: center; }
        .signature-img { max-height: 72px; max-width: 220px; object-fit: contain; }
        @media print { body { margin: 18mm; } .no-print { display: none; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()" style="float:right;padding:8px 14px;border:1px solid #9ca3af;border-radius:8px;background:white">Print / Save PDF</button>
    <div class="center">
        <strong>Contoh Format Rapor</strong>
        <div class="muted">Sistem Informasi Sekolah Akademik</div>
    </div>

    <table class="no-border" style="margin-top:18px">
        <tr><td style="width:130px">Nama Sekolah</td><td>: SISKA</td><td style="width:130px">Kelas</td><td>: {{ $rapor->kelas->nama_kelas ?? '-' }}</td></tr>
        <tr><td>Nama Siswa</td><td>: {{ $rapor->siswa->nama_lengkap ?? '-' }}</td><td>Semester</td><td>: {{ $rapor->semester }}</td></tr>
        <tr><td>NIS / NISN</td><td>: {{ $rapor->siswa->nis ?? '-' }} / {{ $rapor->siswa->nisn ?? '-' }}</td><td>Tahun Pelajaran</td><td>: {{ $rapor->tahun_ajaran }}</td></tr>
    </table>

    <div class="section">A. Sikap dan Perilaku</div>
    <table>
        <tr><th style="width:30px">No</th><th>Uraian</th><th>Predikat</th></tr>
        <tr><td>1</td><td>Kedisiplinan, tanggung jawab, dan kerja sama selama pembelajaran.</td><td>Baik</td></tr>
    </table>

    <div class="section">B. Pengetahuan dan Keterampilan</div>
    <table>
        <thead><tr><th style="width:30px">No</th><th>Mata Pelajaran</th><th style="width:90px">Nilai</th><th>Deskripsi</th></tr></thead>
        <tbody>
            @forelse($rekapNilai as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row['mapel'] }}</td>
                    <td class="center">{{ $row['nilai'] }}</td>
                    <td>Memahami materi dengan capaian rata-rata {{ $row['nilai'] }}.</td>
                </tr>
            @empty
                <tr><td colspan="4" class="center muted">Belum ada nilai.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="section">C. Presensi</div>
    <table>
        <tr><th>Hadir</th><th>Izin</th><th>Sakit</th><th>Alfa</th></tr>
        <tr class="center"><td>{{ $absensi['hadir'] ?? 0 }}</td><td>{{ $absensi['izin'] ?? 0 }}</td><td>{{ $absensi['sakit'] ?? 0 }}</td><td>{{ $absensi['alpha'] ?? 0 }}</td></tr>
    </table>

    <div class="section">D. Catatan Wali Kelas</div>
    <table><tr><td style="height:60px">{{ $rapor->catatan->catatan ?? 'Belum ada catatan.' }}</td></tr></table>

    <div class="signature">
        <div class="signature-box">
            Orang Tua/Wali
            <div style="height:84px"></div>
            <strong>(................................)</strong>
        </div>
        <div class="signature-box">
            Wali Kelas
            <div style="height:84px">
                @if($rapor->wali_signature_data)
                    <img class="signature-img" src="{{ $rapor->wali_signature_data }}" alt="Tanda tangan">
                @endif
            </div>
            <strong>{{ $rapor->wali_signature_name ?: ($wali->guru->nama_lengkap ?? 'Wali Kelas') }}</strong>
        </div>
    </div>
</body>
</html>
