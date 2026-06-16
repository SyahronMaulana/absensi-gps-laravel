<h2>Data Karyawan</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Role</th>
        <th>NIK</th>
        <th>No HP</th>
        <th>Jabatan</th>
    </tr>

    @foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->role }}</td>
        <td>{{ $user->nik }}</td>
        <td>{{ $user->phone }}</td>
        <td>{{ $user->jabatan }}</td>
    </tr>
    @endforeach
</table>