<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Siswa</title>
</head>
<body>
    <h1>Detail Siswa</h1>

    <p><strong>Nama:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Role:</strong> {{ $student->role }}</p>

    <a href="{{ url('/siswa') }}">← Kembali ke daftar</a>
</body>
</html>
