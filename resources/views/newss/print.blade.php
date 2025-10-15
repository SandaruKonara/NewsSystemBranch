<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>News Intelligence Report - 2025</title>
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

        .report-date {
            text-align: center;
            font-size: 16px;
            color: #555;
            margin: 10px 0 20px;
            font-style: italic;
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
            font-size: 12px;
            margin-top: 20px;
            border: 2px solid #000;
        }

        th, td {
            border: 1px solid #000 !important;
            padding: 8px 5px;
            text-align: center;
            vertical-align: top;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        th {
            background-color: #f2f2f2;
            border: 1px solid #000 !important;
            font-weight: bold;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        td.headline {
            text-align: left;
            font-weight: 600;
        }

        td.content {
            text-align: left;
            max-width: 300px;
            word-wrap: break-word;
            line-height: 1.4;
        }

        @media print {
            .print-button {
                display: none;
            }
            
            table {
                border-collapse: collapse !important;
                border: 2px solid #000 !important;
                font-size: 10px;
            }
            
            th, td {
                border: 1px solid #000 !important;
                padding: 6px 4px;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            th {
                background-color: #f2f2f2 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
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
        Annual News Summary Report - 2025 
    </div>

    <div class="report-date">
        Generated on: {{ now('Asia/Colombo')->format('F j, Y - g:i A') }}
    </div>

    <button class="print-button" onclick="window.print()">🖨️ Print Report</button>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Date</th>
                <th style="width: 6%;">Serial No.</th>
                <th style="width: 20%;">Headline</th>
                <th style="width: 30%;">Content</th>
                <th style="width: 6%;">Page No</th>
                <th style="width: 12%;">Category</th>
                <th style="width: 16%;">Newspaper</th>
            </tr>
        </thead>
        <tbody>
            @php
                $grouped = $newsItems
                    ->sortBy(function($item) {
                        return \Carbon\Carbon::parse($item->newspaper_date)->timestamp;
                    })
                    ->groupBy(function($item) {
                        return \Carbon\Carbon::parse($item->newspaper_date)->format('Y.m.d');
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
                        <td class="content">{{ $entry->content ?? 'No content available' }}</td>
                        <td>{{ $entry->page_no }}</td>
                        <td>{{ $entry->category->short_name ?? '-' }}</td>
                        <td>{{ $entry->newspaper->name ?? 'N/A' }}</td>
                    </tr>
                    @php $serial++; @endphp
                @endforeach
            @endforeach
        </tbody>
    </table>

</body>
</html>
