<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Permohonan Aktif Kuliah</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #000;
            margin: 2cm;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .mt-2 {
            margin-top: 0.5em;
        }

        .mt-3 {
            margin-top: 1em;
        }

        .mt-4 {
            margin-top: 1.5em;
        }

        .indent {
            text-indent: 2em;
        }

        .signature {
            margin-top: 60px;
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1em;
        }

        td {
            vertical-align: top;
            padding: 2px 0;
        }

        em {
            font-style: normal;
        }
    </style>
</head>

<body>
    <div class="text-right">
        Mataram, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>

    <table>
        <tr>
            <td style="width: 100px;">Perihal</td>
            <td style="width: 10px;">:</td>
            <td>Permohonan Pembuatan Surat Keterangan Aktif Kuliah</td>
        </tr>
        <tr>
            <td>Lampiran</td>
            <td>:</td>
            <td>1 Lembar</td>
        </tr>
    </table>

    <div class="mt-3">
        Kepada<br>
        Yth. <strong>Dekan Fakultas Dharma Duta, Brahma Widya, dan Dharma Sastra</strong><br>
        di-<br>
        <span style="margin-left: 2em;">Tempat</span>
    </div>

    <div class="mt-3">
        Om Swastiastu,<br><br>
        Saya yang bertanda tangan di bawah ini:
    </div>

    <table class="mt-2">
        <tr>
            <td style="width: 200px;">Nama</td>
            <td>:</td>
            <td>{{ $permohonan->nama_mahasiswa ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>:</td>
            <td>{{ $permohonan->nim_mahasiswa ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>Tempat, Tanggal Lahir</td>
            <td>:</td>
            <td>{{ $permohonan->tempat_lahir ?? null }}, {{ \Carbon\Carbon::parse($permohonan->tanggal_lahir)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td>Jurusan/Program Studi</td>
            <td>:</td>
            <td>{{ $permohonan->jurusan ?? '........' }} / {{ $permohonan->prodi->name ?? '........' }}</td>
        </tr>
        <tr>
            <td>Semester</td>
            <td>:</td>
            <td>{{ $permohonan->semester ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $permohonan->alamat ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>Telp/HP</td>
            <td>:</td>
            <td>{{ $permohonan->no_telp ?? '..........................................' }}</td>
        </tr>
    </table>

    <div class="mt-3">
        Memohon Surat Keterangan Aktif Kuliah sebagai syarat untuk
        <em>{{ $permohonan->alasan ?? 'keperluan surat aktif kuliah' }}</em>.
    </div>

    <div class="mt-3">
        Demikian surat pernyataan ini dibuat untuk pertimbangan.<br>
        Atas perhatian Bapak/Ibu, saya ucapkan terima kasih.
    </div>

    <div class="">
        <table>
            <tr>
                <td width="60%"></td>
                <td width="40%"></td>
            </tr>
            <tr>
                <td></td>
                <td style="text-align: center;">Hormat Saya,</td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <br><br>
                </td>
            </tr>
            <tr>
                <td></td>
                <td style="text-align: center;"><strong>{{ $permohonan->nama_mahasiswa ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td></td>
                <td height="5%" style="text-align: center;">
                    <div style="border-bottom: 1px solid #000;width: 100%;"></div>
                    <div style="margin-top: 2px;">{{ $permohonan->nim_mahasiswa ?? '-' }}</div>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>