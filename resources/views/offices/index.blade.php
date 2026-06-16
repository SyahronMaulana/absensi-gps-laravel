<h2>Daftar Lokasi Kantor</h2>

<a href="{{ route('offices.create') }}">
    Tambah Lokasi
</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Kantor</th>
        <th>Latitude</th>
        <th>Longitude</th>
        <th>Radius</th>
    </tr>

    @foreach($offices as $office)
        <tr>
            <td>{{ $office->nama_kantor }}</td>
            <td>{{ $office->latitude }}</td>
            <td>{{ $office->longitude }}</td>
            <td>{{ $office->radius_meter }} Meter</td>
        </tr>
    @endforeach
</table>