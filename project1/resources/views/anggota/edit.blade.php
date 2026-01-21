<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Anggota</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            max-width: 600px;
            margin: auto;
        }
        h1 {
            text-align: center;
            color: #1a237e;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        .btn {
            margin-top: 25px;
            width: 100%;
            background: #1a237e;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-back {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            color: #1a237e;
            font-weight: bold;
        }
        img {
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="card">

    <a href="/anggota" class="btn-back">← Kembali ke Data Anggota</a>

    <h1>✏️ Edit Data Anggota</h1>

    <!-- Tambahkan enctype -->
    <form method="POST" action="/anggota/update/{{ $data->id }}" enctype="multipart/form-data">
        @csrf

        <label>Nama</label>
        <input type="text" name="nama" value="{{ $data->nama }}" required>

        <label>Jabatan</label>
        <input type="text" name="jabatan" value="{{ $data->jabatan }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ $data->email }}" required>

        <label>Divisi</label>
        <input type="text" name="divisi" value="{{ $data->divisi }}" required>

        <!-- ================================ -->
        <!-- 🔥 TAMBAHAN INPUT UPLOAD FOTO -->
        <!-- ================================ -->
        <label>Foto Anggota</label>
        <input type="file" name="foto">

        @if($data->foto)
            <p>Foto Sekarang:</p>
            <img src="{{ asset('storage/' . $data->foto) }}" width="120">
        @endif

        <!-- ================================ -->
        <!-- 🔥 TAMBAHAN INPUT UPLOAD FILE -->
        <!-- ================================ -->
        <label>File Lampiran</label>
        <input type="file" name="file">

        @if($data->file)
            <p>File Sekarang: 
                <a href="{{ asset('storage/' . $data->file) }}" target="_blank">
                    Download
                </a>
            </p>
        @endif

        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>

</div>

</body>
</html>
