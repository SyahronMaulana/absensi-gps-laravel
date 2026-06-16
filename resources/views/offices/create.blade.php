<h2>Tambah Lokasi Kantor</h2>

<form action="{{ route('offices.store') }}" method="POST">
    @csrf

    <div>
        <label>Nama Kantor</label><br>
        <input type="text" name="nama_kantor">
    </div>

    <br>

    <div>
        <label>Latitude</label><br>
        <input type="text" name="latitude">
    </div>

    <br>

    <div>
        <label>Longitude</label><br>
        <input type="text" name="longitude">
    </div>

    <br>

    <div>
        <label>Radius Meter</label><br>
        <input type="number" name="radius_meter">
    </div>

    <br>

    <button type="submit">
        Simpan
    </button>
</form>