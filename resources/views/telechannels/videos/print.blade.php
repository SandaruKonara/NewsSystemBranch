<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TV Channel News Intelligence Report - 2025</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 40px;
            color: #000;
        }

        .gov-header {
            display: flex;
            align-items: center;
            gap: 15px;
            background-color: #8B0000;
            color: white;
            padding: 15px 30px;
            justify-content: center;
            border-radius: 6px;
            margin-bottom: 30px;
        }

        .gov-header img {
            height: 60px;
            width: auto;
        }

        .gov-header .text-block {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .gov-header h2 {
            margin: 0;
            font-weight: normal;
        }

        .section-title {
            text-align: center;
            font-weight: bold;
            margin: 30px 0 10px;
            font-size: 20px;
            border-bottom: 2px solid #444;
            padding-bottom: 5px;
        }

        .print-button {
            float: right;
            margin-bottom: 20px;
            padding: 8px 16px;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #222;
            padding: 8px 5px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        td.headline {
            text-align: left;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="gov-header">
        <img src="{{ asset('storage/navbarimages/government.png') }}" alt="Sri Lanka Emblem">
        <div class="text-block">
            <h2>ආරක්ෂක අමාත්‍යාංශය - මාධ්‍ය කේන්ද්‍රය</h2>
            <h2>Ministry of Defence - Media Center</h2>
        </div>
    </div>

    <div class="section-title">
        TV Channel News Summary Report - 2025
    </div>

    <button class="print-button" onclick="window.print()">🖨️ Print Report</button>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>News ID</th>
                <th>Headline</th>
                <th>Category</th>
                <th>Channel</th>
            </tr>
        </thead>
        <tbody>
            @php
                $grouped = $newsItems
                    ->sortBy(function($item) {
                        return \Carbon\Carbon::parse($item->created_at)->timestamp;
                    })
                    ->groupBy(function($item) {
                        return \Carbon\Carbon::parse($item->created_at)->format('Y.m.d');
                    });
                $serial = 1;
            @endphp
            @foreach ($grouped as $date => $entries)
                @foreach ($entries as $index => $entry)
                    <tr>
                        @if ($index === 0)
                            <td rowspan="{{ $entries->count() }}">{{ $date }}</td>
                        @endif
                        <td>{{ str_pad($serial, 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="headline">{{ $entry->headline }}</td>
                        <td>{{ $entry->category->short_name ?? '-' }}</td>
                        <td>{{ $entry->telechannel->name ?? 'N/A' }}</td>
                    </tr>
                    @php $serial++; @endphp
                @endforeach
            @endforeach
        </tbody>
    </table>

</body>
</html>
