<table>
    <tr>
        <td colspan="6" align="center">
            <h2>LAPORAN ABSENSI SISWA</h2>
            <p>Bulan {{ $bulan }} Tahun {{ $tahun }}</p>
        </td>
    </tr>

    <tr>
        <th>Nama</th>
        <th>Hadir</th>
        <th>Izin</th>
        <th>Sakit</th>
        <th>Alpha</th>
    </tr>

    @foreach($data as $d)
        <tr>
            <td>{{ $d['nama'] }}</td>
            <td>{{ $d['hadir'] }}</td>
            <td>{{ $d['izin'] }}</td>
            <td>{{ $d['sakit'] }}</td>
            <td>{{ $d['alpha'] }}</td>
        </tr>
    @endforeach

    <tr><td colspan="6"></td></tr>

    <tr>
        <td colspan="4"></td>
        <td colspan="2" align="center">
            Kepala Sekolah
            <br><br><br>
            (Pak Budi Testing 😄)
        </td>
    </tr>
</table>