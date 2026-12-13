<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
        }

        h1 {
            font-size: 20px;
            margin: 0;
        }

        h2 {
            font-size: 14px;
            margin: 24px 0 8px;
        }

        .muted {
            color: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #dbeafe;
            text-align: left;
        }

        th,
        td {
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
        }

        .r {
            text-align: right;
        }

        .box {
            margin-top: 12px;
        }

        .box td {
            border: 0;
            padding: 2px 0;
        }
    </style>
</head>

<body>
    <h1>Laporan Penjualan</h1>
    <p class="muted">{{ $user->store_name ?: $user->name }} &middot; {{ $report['label'] }} ({{ $report['range'] }})</p>

    <table class="box">
        <tr>
            <td width="35%">Total Pendapatan</td>
            <td><strong>Rp {{ number_format($report['revenue'], 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Jumlah Pesanan</td>
            <td>{{ $report['orders'] }}</td>
        </tr>
        <tr>
            <td>Rata-rata per Pesanan</td>
            <td>Rp {{ number_format($report['average'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <h2>Rincian Pendapatan</h2>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th class="r">Pesanan</th>
                <th class="r">Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($report['chart'] as $c)
                <tr>
                    <td>{{ $c['label'] }}</td>
                    <td class="r">{{ $c['count'] }}</td>
                    <td class="r">Rp {{ number_format($c['total'], 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Produk Sering Habis (90 hari terakhir)</h2>
    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="r">Kali Habis</th>
                <th>Terakhir Habis</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($out as $o)
                <tr>
                    <td>{{ $o['name'] }}</td>
                    <td class="r">{{ $o['times'] }}x</td>
                    <td>{{ $o['last_at'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="muted">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="muted" style="margin-top:24px">Dicetak {{ now()->translatedFormat('d M Y H:i') }}</p>
</body>

</html>
