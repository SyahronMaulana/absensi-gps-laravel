<h2>Absensi Masuk</h2>

<form action="{{ route('attendance.store') }}" method="POST">
    @csrf

    <input type="hidden" name="latitude" id="latitude">
    <input type="hidden" name="longitude" id="longitude">

    <button type="button" onclick="getLocation()">
        Ambil Lokasi
    </button>

    <br><br>

    <button type="submit">
        Absen Sekarang
    </button>
</form>

<script>
function getLocation()
{
    navigator.geolocation.getCurrentPosition(function(position)
    {
        document.getElementById('latitude').value =
            position.coords.latitude;

        document.getElementById('longitude').value =
            position.coords.longitude;

        alert('Lokasi berhasil diambil');
    });
}
</script>