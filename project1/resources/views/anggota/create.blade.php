<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            padding: 30px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            max-width: 500px;
        }
        h2 {
            color: #1a237e;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            margin-bottom: 15px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #1a237e;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>➕ Tambah Anggota Perusahaan</h2>

    <form method="POST" action="{{ route('anggota.store') }}" enctype="multipart/form-data">
        @csrf

        <label>Nama</label>
        <input type="text" name="nama" required>

        <label>Jabatan</label>
        <input type="text" name="jabatan" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Divisi</label>
        <input type="text" name="divisi" required>

        <label>Foto Anggota</label>
        <input type="file" name="foto">

        <label>File Lampiran (PDF/DOC)</label>
        <input type="file" name="file">

        <button type="submit">Simpan Data</button>
    </form>
</div>

</body>
</html>
