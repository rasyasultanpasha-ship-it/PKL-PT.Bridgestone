<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota Perusahaan</title>
    <style>
        body {
            
            height: 50px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        h1 {
            color: #1a237e;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background: #1a237e;
            color: white;
            padding: 10px;
        }
        td {
            width: 60px;
            height: 60px;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .btn {
            background: #1a237e;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 6px;
        }
        .btn-edit {
            background: #ffa000;
            color: white;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-hapus {
            background: #d32f2f;
            color: white;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        .foto-profil {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }
    </style>
</head>                       
<body>

<div class="card">
    <h1>📊 Data Anggota Perusahaan</h1>
    <a href="/anggota/tambah" class="btn">+ Tambah Anggota</a>

    <br><br>

    <table>
        <tr>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Email</th>
            <th>Divisi</th>
            <th>Foto</th>
            <th>File</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $a)
        <tr>
            <td>{{ $a->nama }}</td>
            <td>{{ $a->jabatan }}</td>
            <td>{{ $a->email }}</td>
            <td>{{ $a->divisi }}</td>

            <!-- FOTO -->
            <td>
                @if($a->foto)
                    <img src="{{ asset('storage/' . $a->foto) }}" class="foto-profil" alt="Foto">
                @else
                    -
                @endif
            </td>

            <!-- FILE -->
            <td>
                @if($a->file)
                    <a href="{{ asset('storage/' . $a->file) }}" download>
                        {{ basename($a->file) }}
                    </a>
                @else
                    -
                @endif
            </td>

            <!-- AKSI -->
            <td>
                <a href="/anggota/edit/{{ $a->id }}" class="btn-edit">Edit</a>
                <a href="/anggota/hapus/{{ $a->id }}" 
                class="btn-hapus"
                onclick="return confirm('Yakin hapus data ini?')">
                    Hapus
                </a>
            </td>
        </tr>
        @endforeach

    </table>
</div>

</body>
</html>
