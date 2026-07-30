<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
</head>
<body>

<h2>Tambah Siswa</h2>

<form action="{{ route('siswas.store') }}" method="POST">

@csrf

Nama:
<br>
<input type="text" name="nama">
<br><br>

Kelas:
<br>
<input type="text" name="kelas">
<br><br>

<button type="submit">
Simpan
</button>

</form>

</body>
</html>