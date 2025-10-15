<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Radio Channel News Intelligence Report - 2025</title>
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

        td.classification {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
        }

        /* Classification color coding */
        .classification-positive { background-color: #e8f5e8; color: #2e7d32; }
        .classification-negative { background-color: #ffebee; color: #c62828; }
        .classification-neutral { background-color: #f3f4f6; color: #374151; }
        .classification-critical { background-color: #fce4ec; color: #ad1457; }
        .classification-urgent { background-color: #fff3e0; color: #e65100; }
        .classification-high { background-color: #ffebee; color: #c62828; }
        .classification-medium { background-color: #fff8e1; color: #f57c00; }
        .classification-low { background-color: #e8f5e8; color: #2e7d32; }
        .classification-routine { background-color: #f3f4f6; color: #374151; }
        .classification-default { background-color: #e3f2fd; color: #1565c0; }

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
            
            .classification-positive { background-color: #e8f5e8 !important; }
            .classification-negative { background-color: #ffebee !important; }
            .classification-neutral { background-color: #f3f4f6 !important; }
            .classification-critical { background-color: #fce4ec !important; }
            .classification-urgent { background-color: #fff3e0 !important; }
            .classification-high { background-color: #ffebee !important; }
            .classification-medium { background-color: #fff8e1 !important; }
            .classification-low { background-color: #e8f5e8 !important; }
            .classification-routine { background-color: #f3f4f6 !important; }
            .classification-default { background-color: #e3f2fd !important; }
            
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
        Radio Channel News Summary Report - 2025
    </div>

    <div class="report-date">
        Generated on: {{ now('Asia/Colombo')->format('F j, Y - g:i A') }}
    </div>

    <button class="print-button" onclick="window.print()">🖨️ Print Report</button>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Date</th>
                <th style="width: 8%;">Serial No.</th>
                <th style="width: 20%;">Headline</th>
                <th style="width: 30%;">Content</th>
                <th style="width: 10%;">Category</th>
                <th style="width: 12%;">News Classification</th>
                <th style="width: 10%;">Channel</th>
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
                
                // Function to get classification styling based on database value
                function getClassificationStyle($entry) {
                    // Try different ways to get the classification name
                    $classificationName = '';
                    
                    if (isset($entry->classification)) {
                        if (is_object($entry->classification)) {
                            // If it's an object, try to get the name
                            $classificationName = $entry->classification->name ?? $entry->classification->NAME ?? '';
                        } elseif (is_array($entry->classification)) {
                            // If it's an array, try to get the name
                            $classificationName = $entry->classification['name'] ?? $entry->classification['NAME'] ?? '';
                        } else {
                            // If it's a string
                            $classificationName = $entry->classification;
                        }
                    }
                    
                    // Fallback: try alternative field names
                    if (empty($classificationName)) {
                        $classificationName = $entry->news_classification ?? $entry->newsClassification ?? 'Not Classified';
                        if (is_object($classificationName)) {
                            $classificationName = $classificationName->name ?? $classificationName->NAME ?? 'Not Classified';
                        }
                    }
                    
                    $classification = strtolower(trim($classificationName));
                    
                    switch ($classification) {
                        case 'positive':
                            return ['class' => 'classification-positive', 'display' => 'Positive'];
                        case 'negative':
                            return ['class' => 'classification-negative', 'display' => 'Negative'];
                        case 'neutral':
                            return ['class' => 'classification-neutral', 'display' => 'Neutral'];
                        case 'critical':
                            return ['class' => 'classification-critical', 'display' => 'Critical'];
                        case 'urgent':
                            return ['class' => 'classification-urgent', 'display' => 'Urgent'];
                        case 'high':
                            return ['class' => 'classification-high', 'display' => 'High'];
                        case 'medium':
                            return ['class' => 'classification-medium', 'display' => 'Medium'];
                        case 'low':
                            return ['class' => 'classification-low', 'display' => 'Low'];
                        case 'routine':
                            return ['class' => 'classification-routine', 'display' => 'Routine'];
                        default:
                            return ['class' => 'classification-default', 'display' => ucfirst($classificationName) ?: 'Not Classified'];
                    }
                }
            @endphp
            @foreach ($grouped as $date => $entries)
                @foreach ($entries as $index => $entry)
                    @php
                        $classification = getClassificationStyle($entry);
                    @endphp
                    <tr>
                        @if ($index === 0)
                            <td rowspan="{{ $entries->count() }}">{{ $date }}</td>
                        @endif
                        <td>{{ str_pad($serial, 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="headline">{{ $entry->headline }}</td>
                        <td class="content">{{ $entry->content ?? 'Content not available' }}</td>
                        <td>{{ $entry->category->short_name ?? '-' }}</td>
                        <td class="classification {{ $classification['class'] }}">{{ $classification['display'] }}</td>
                        <td>{{ $entry->radiochannel->name ?? 'N/A' }}</td>
                    </tr>
                    @php $serial++; @endphp
                @endforeach
            @endforeach
        </tbody>
    </table>

</body>
</html>