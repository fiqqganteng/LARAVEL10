<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
</head>
<body>

<h2>Edit Siswa</h2>

<form action="{{ route('siswas.update',$siswa->id) }}" method="POST">

@csrf
@method('PUT')

Nama:
<br>
<input type="text" name="nama" value="{{ $siswa->nama }}">
<br><br>

Kelas:
<br>
<input type="text" name="kelas" value="{{ $siswa->kelas }}">
<br><br>

<button type="submit">
Update
</button>

</form>

</body>
</html>