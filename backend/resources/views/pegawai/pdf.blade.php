<html>
    <head>
        <style>
            @page {
                size: A4 landscape;
                margin: 10mm;
            }

            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
                margin: 0;
                padding: 0;
            }

            h1 {
                text-align: center;
                font-size: 16px;
                margin-bottom: 20px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
                table-layout: fixed;
            }

            table, th, td {
                border: 1px solid black;
            }

            th, td {
                padding: 8px;
                text-align: left;
                word-wrap: break-word;
            }

            th {
                background-color: blue;
                color: white;
                font-weight: bold;
            }

            td {
                word-wrap: break-word;
                max-width: 100px;
            }
        </style>
    </head>
    <body>
        <h1>Daftar Pegawai</h1>
        <table>
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Tempat Lahir</th>
                    <th>Alamat</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Golongan</th>
                    <th>Eselon</th>
                    <th>Jabatan</th>
                    <th>Tempat Kerja</th>
                    <th>Agama</th>
                    <th>Unit Kerja</th>
                    <th>No HP</th>
                    <th>NPWP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pegawais as $pegawai)
                    <tr>
                        <td>{{ $pegawai->nip }}</td>
                        <td>{{ $pegawai->nama_lengkap }}</td>
                        <td>{{ $pegawai->tempat_lahir }}</td>
                        <td>{{ $pegawai->alamat }}</td>
                        <td>{{ $pegawai->tanggal_lahir }}</td>
                        <td>{{ $pegawai->jenkel }}</td>
                        <td>{{ $pegawai->golongan->kode_golongan ?? '-' }}</td>
                        <td>{{ $pegawai->jabatan->kode_eselon ?? '-' }}</td>
                        <td>{{ $pegawai->jabatan->nama_jabatan ?? '-' }}</td>
                        <td>{{ $pegawai->unitKerja->tempat_kerja ?? '-' }}</td>
                        <td>{{ $pegawai->agama }}</td>
                        <td>{{ $pegawai->unitKerja->nama_unit ?? '-' }}</td>
                        <td>{{ $pegawai->no_hp }}</td>
                        <td>{{ $pegawai->npwp }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>
