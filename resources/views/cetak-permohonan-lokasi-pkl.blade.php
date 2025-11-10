<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Permohonan PKL</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 2cm;
            font-size: 12pt;
            line-height: 1.5;
        }

        .text-right {
            text-align: right;
        }

        .signature {
            margin-top: 60px;
            text-align: right;
        }

        table {
            width: 100%;
        }

        td {
            vertical-align: top;
            padding-bottom: 5px;
        }

        .indent {
            text-indent: 50px;
        }
    </style>
</head>

<body>

    <p>Kepada Yth.<br>
        Dekan Fakultas Dharma Duta, Brahma Widya, dan Dharma Sastra IAHN Gde Pudja Mataram<br>
        <br>
        Di Tempat
    </p>

    <p>Dengan Hormat <br>
        Saya yang bertanda tangan dibawah ini:</p>

    <table>
        <tr>
            <td width="25%">Nama</td>
            <td width="5%">:</td>
            <td>{{ $permohonan->nama_mahasiswa ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>NIM</td>
            <td>:</td>
            <td>{{ $permohonan->nim_mahasiswa ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>Program Studi</td>
            <td>:</td>
            <td>{{ $permohonan->prodi->name ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>Fakultas</td>
            <td>:</td>
            <td>{{ $permohonan->fakultas == '1' ? 'Dharma Duta, Brahma Widya, dan Dharma Sastra' : '..........................................' }}</td>
        </tr>
        <tr>
            <td>No. HP</td>
            <td>:</td>
            <td>{{ $permohonan->no_telp ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>Lokasi PKL</td>
            <td>:</td>
            <td>{{ $permohonan->lokasi_pkl ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td>:</td>
            <td>{{ $permohonan->alamat ?? '..........................................' }}</td>
        </tr>
    </table>

    <p class="indent" style="text-align: justify;">
        Dengan ini bermaksud mengajukan permohonan untuk mendapatkan surat pengantar Praktik Kerja Lapangan (PKL)
        dari Fakultas Dharma Duta, Brahma Widya, dan Dharma Sastra. Surat pengantar Praktik Keja Lapangan (PKL)
        dibutuhkan untuk keperluan penempatan lokasi Praktik Kerja Lapangan (PKL).
    </p>

    <p class="indent" style="text-align: justify;">
        Saya sangat berharap Bapak/Ibu dapat memenuhi ini agar proses Praktik Kerja Lapangan (PKL) saya dapat berjalan
        lancar. Atas perhatiannya dan bantuan Bapak/Ibu, saya ucapkan terima kasih.
    </p>

    @php
    use Carbon\Carbon;
    \Carbon\Carbon::setLocale('id');
    @endphp

    <div class="">
        <table>
            <tr>
                <td width="60%"></td>
                <td width="40%" style="text-align: right;">Mataram, {{ Carbon::now()->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td></td>
                <td style="text-align: right;">Hormat Saya,</td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <br><br>
                </td>
            </tr>
            <tr>
                <td></td>
                <td> {{ $permohonan->nama_mahasiswa ?? '-' }}</td>
            </tr>
            <tr>
                <td></td>
                <td height="5%">
                    <div style="border-bottom: 1px solid #000;width: 100%;"></div>
                    <div style="margin-top: 5px;">{{ $permohonan->nim_mahasiswa ?? '-' }}</div>
                </td>
            </tr>
        </table>
    </div>

</body>

</html>