<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Perjanjian Pinjaman</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; line-height: 1.4; }
        .main-table { width: 100%; border-collapse: collapse; border: 1px solid #000; }
        .main-table td, .main-table th { border: 1px solid #000; padding: 6px; vertical-align: top; }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { border: none; }
        .logo { width: 60px; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .ttd-table { width: 100%; border-collapse: collapse; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; height: 80px; vertical-align: bottom; }
        .no-border { border: none !important; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td class="center" style="width: 15%;">
                <img src="{{ public_path('images/logo.png') }}" class="logo">
            </td>
            <td class="center" style="width: 70%;">
                <span class="bold" style="font-size:16px;">BUKTI PERJANJIAN PINJAMAN<br>DIVIDAS</span>
            </td>
        </tr>
    </table>
    <table class="main-table" style="margin-top:30px;">
        <tr>
            <td colspan="2" class="center bold" style="background-color: #f2f2f2;">DETAIL PINJAMAN</td>
        </tr>
        <tr>
            <td style="width:30%;"><span class="bold">ID Pinjaman</span></td>
            <td>#{{ $pinjam->id }}</td>
        </tr>
        <tr>
            <td><span class="bold">Nama Peminjam</span></td>
            <td>{{ $pinjam->user->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td><span class="bold">NIK Peminjam</span></td>
            <td>{{ $pinjam->user->nik ?? '-' }}</td>
        </tr>
        <tr>
            <td><span class="bold">Tanggal Pengajuan</span></td>
            <td>{{ \Carbon\Carbon::parse($pinjam->created_at)->translatedFormat('j F Y') }}</td>
        </tr>
        <tr>
            <td><span class="bold">Tanggal Disetujui</span></td>
            <td>{{ \Carbon\Carbon::parse($pinjam->disetujui_pada)->translatedFormat('j F Y') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="center bold" style="background-color: #f2f2f2;">RINCIAN DANA</td>
        </tr>
        <tr>
            <td><span class="bold">Jumlah Pinjaman Pokok</span></td>
            <td>Rp {{ number_format($pinjam->jumlah, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><span class="bold">Fee Platform</span></td>
            <td>Rp {{ number_format($pinjam->fee, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="2" class="center bold" style="background-color: #f2f2f2;">SKEMA PENGEMBALIAN</td>
        </tr>
        <tr>
            <td><span class="bold">Total Pengembalian</span></td>
            <td class="bold">Rp {{ number_format($pinjam->jumlah, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><span class="bold">Tenor</span></td>
            <td>{{ $pinjam->tenor_bulan }} bulan</td>
        </tr>
        <tr>
            <td><span class="bold">Angsuran per Bulan</span></td>
            <td>Rp {{ number_format($pinjam->angsuran_bulanan, 0, ',', '.') }}</td>
        </tr>
    </table>
    <table class="ttd-table">
        <tr>
            <td style="width:50%;">Peminjam,</td>
            <td style="width:50%;">Mengetahui, Admin Dividas</td>
        </tr>
        <tr>
            <td><br><br><br>({{ $pinjam->user->nama ?? '....................' }})</td>
            <td><br><br><br>(....................)</td>
        </tr>
    </table>
</body>
</html>