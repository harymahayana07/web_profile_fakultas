<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Formulir Permohonan Izin Cuti Akademik</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            margin: 0cm 1cm 0cm 1cm;
            color: #000;
        }

        .header {
            display: flex;
            align-items: center;
            padding-bottom: 10px;
        }

        .logo {
            width: 80px;
            margin-right: 15px;
        }

        .kop-text {
            flex: 1;
        }

        .kop-text h3,
        .kop-text h4,
        .kop-text p {
            margin: 2px 0;
        }

        .sub-header {
            text-align: center;
            font-weight: bold;
            border: 1px solid #000;
            margin: 0px 20px 0px 20px;
            padding: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            vertical-align: top;
            padding: 2px 0;
        }

        .indent {
            text-indent: 2em;
        }

        .signature {
            margin-top: 40px;
        }

        .ttd {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }

        .note {
            font-size: 11pt;
            margin-top: 20px;
        }

        em {
            font-style: normal;
        }
    </style>
</head>

<body>
    <!-- Header Kop Surat -->
    <div class="header">
        <table border="0">
            <tr>
                <td width="15%">
                    <br>
                    <img src="{{ public_path('admin/assets/img/iahn.jpeg') }}" alt="Logo" class="logo">
                </td>
                <td width="45%" style="justify-content: center;">
                    <div class="kop-text">
                        <br>
                        <p style="font-weight: 900; font-size: 11px;">INSTITUT AGAMA HINDU NEGERI<br>GDE PUJA MATARAM <br>
                            FAKULTAS DHARMA DUTA, BRAHMA WIDYA DAN DHARMA SASTRA</p>
                    </div>
                </td>
                <td width="40%">
                    <div class="kop-text" style="margin-left: 12px;">
                        <p style="font-size: 10px;">
                            Gedung Fakultas Dharma Duta, Brahma Widya dan Dharma Sastra <br>
                            Kampus IAHN Gde Pudja Mataram <br>
                            Jalan Pancaka No. 7 B Mataram <br>
                            Telp.(0370) 628382 ;E-mail: <br>
                            <span><a href="https://iahn-gdepudja.ac.id/">info@iahn-gdepudja.ac.id</a></span> <br>
                            www.iahn-gdepudja.ac.id
                        </p>
                    </div>
                </td>
            </tr>

        </table>
    </div>

    <!-- Sub Header -->
    <div class="sub-header">
        FORMULIR PERMOHONAN IZIN CUTI AKADEMIK
    </div>

    <!-- Isi Surat -->
    <p style="font-size: 13px;"><strong>Hal:</strong> Cuti Akademik</p>

    <p style="font-size: 13px;">Kepada<br>
        Yth. Dekan Fakultas Dharma Duta, Brahma Widya dan Dharma Sastra IAHN Gde Pudja Mataram<br>
        Jalan Pancaka No. 7 B Mataram
    </p>

    <p style="font-size: 13px;">Om Swastiastu, <br>
        Saya yang bertanda tangan di bawah ini:</p>

    <table>
        <tr>
            <td width="30%" style="font-size: 13px;">1. Nama</td>
            <td width="3%" style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">{{ $cuti->nama_mahasiswa ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td style="font-size: 13px;">2. NIM</td>
            <td style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">{{ $cuti->nim_mahasiswa ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td style="font-size: 13px;">3. Fakultas</td>
            <td style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">{{ $cuti->fakultas == '1' ? 'Dharma Duta, Brahma Widya dan Dharma Sastra' : '..........................................' }}</td>
        </tr>
        <tr>
            <td style="font-size: 13px;">4. Jurusan</td>
            <td style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">
                @if($cuti->jurusan == '1')
                Dharma Duta
                @elseif($cuti->jurusan == '2')
                Brahma Widya
                @elseif($cuti->jurusan == '3')
                Dharma Sastra
                @else
                ..........................................
                @endif
            </td>
        </tr>
        <tr>
            <td style="font-size: 13px;">5. Program Studi</td>
            <td style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">{{ $cuti->prodi->name ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td style="font-size: 13px;">6. Alamat Sekarang</td>
            <td style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">{{ $cuti->alamat_sekarang ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td style="font-size: 13px;">7. Alasan Cuti</td>
            <td style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">{{ $cuti->alasan_cuti ?? '..........................................' }}</td>
        </tr>
        <tr>
            <td style="font-size: 13px;">8. Terhitung Mulai Semester</td>
            <td style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">{{ $cuti->semester ?? '........' }} Tahun Akademik {{ $cuti->tahun_akademik ?? '........' }}</td>
        </tr>
        <tr>
            <td style="font-size: 13px;">9. Sks yang diperoleh saat ini</td>
            <td style="font-size: 13px;">:</td>
            <td style="font-size: 13px;">{{ $cuti->sks_yang_diperoleh_saat_ini ?? '........' }}</td>
        </tr>
    </table>

    <p style="font-size: 13px;">Sebagai bahan pertimbangan, kami sertakan bukti-bukti yang diperlukan antara lain:</p>
    <ol>
        <li style="font-size: 13px;">Print Out Surat Pengajuan Cuti</li>
        <li style="font-size: 13px;">Print Out Pembayaran SPP Terakhir</li>
        <li style="font-size: 13px;">Kartu Tanda Mahasiswa (KTM)</li>
        <li style="font-size: 13px;">Print Out KRS dan KHS Terakhir</li>
    </ol>

    <p style="font-size: 13px;">Demikian surat permohonan cuti ini saya buat untuk dipertimbangkan, sebelum dan sesudahnya saya ucapkan terima kasih.</p>

    <div class=" signature">
        <div class="ttd" style="font-size: 13px;">
            Menyetujui,<br>
            Pembimbing Akademik,<br><br><br><br>
            (.....................................)<br>
            NIP. ..................................
        </div>

        <div class="ttd" style="float: right; font-size: 13px;">
            <br>
            Hormat saya,<br><br><br><br>
            <strong>{{ $cuti->nama_mahasiswa ?? '(Nama Mahasiswa)' }}</strong><br>
            NIM. {{ $cuti->nim_mahasiswa ?? '.................' }}
        </div>
    </div>

    <div class="signature" style="padding-top: 60px;">
        <div class="ttd" style="font-size: 13px;">
            Fakultas Dharma Duta, Brahma Widya & Dharma Sastra<br>
            Wakil Dekan 1<br><br><br>
            (.....................................)<br>
            NIP. ..................................
        </div>

        <div class="ttd" style="float: right; text-align: center; font-size: 13px;">
            Jurusan
            @if($cuti->jurusan == '1')
            Dharma Duta
            @elseif($cuti->jurusan == '2')
            Brahma Widya
            @elseif($cuti->jurusan == '3')
            Dharma Sastra
            @else
            ..........................................
            @endif
            <br>
            Ketua Jurusan<br><br><br>
            (.....................................)<br>
            NIP. ..................................
        </div>
    </div>

    <div class="note" style="font-size: 13px;">
        <strong>Tembusan:</strong><br>
        1. Dekan Fakultas Dharma Duta, Brahma Widya & Dharma Sastra<br>
        2. Dosen PA<br>
        3. Subag Akademik dan Kemahasiswaan<br>
        4. Arsip<br><br>
        <em>NB: Bagi Mahasiswa yang telah berakhir masa cuti akademiknya diharapkan segera melapor ke Sub Bagian Tata Usaha Fakultas untuk pengaktifan kembali.</em>
    </div>

</body>

</html>