<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thermal Print - {{ $purchase->batch_ref }}</title>
    <style>
        @page {
            size: 80mm auto; /* Thermal paper width, auto height */
            margin: 5mm 2mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            font-size: 10pt;
            width: 76mm;
            margin: 0 auto;
        }

        .thermal-card {
            border: 1px dashed #000;
            padding: 5mm;
            margin-bottom: 5mm;
            page-break-inside: avoid;
        }

        .card-header {
            text-align: center;
            font-weight: bold;
            font-size: 12pt;
            border-bottom: 1px solid #000;
            padding-bottom: 2mm;
            margin-bottom: 3mm;
        }

        .card-row {
            margin: 2mm 0;
            display: flex;
            justify-content: space-between;
        }

        .card-label {
            font-weight: bold;
        }

        .card-value {
            font-family: 'Courier New', monospace;
        }

        .card-pin {
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
            padding: 3mm;
            border: 1px solid #000;
            margin: 3mm 0;
        }

        .card-footer {
            text-align: center;
            font-size: 8pt;
            border-top: 1px dashed #000;
            padding-top: 2mm;
            margin-top: 3mm;
        }

        @media print {
            body {
                width: 76mm;
            }
        }
    </style>
</head>
<body>
    @foreach($purchase->pins as $pin)
        <div class="thermal-card">
            <div class="card-header">
                {{ $purchase->network }} ₦{{ number_format($purchase->denomination) }}
            </div>

            <div class="card-row">
                <span class="card-label">S/N:</span>
                <span class="card-value">{{ $pin['serial'] }}</span>
            </div>

            <div class="card-row">
                <span class="card-label">Ref:</span>
                <span class="card-value">{{ $pin['ref'] }}</span>
            </div>

            <div class="card-pin">
                {{ rtrim(chunk_split($pin['pin'], 4, '-'), '-') }}
            </div>

            <div class="card-footer">
                {{ $pin['date'] }} {{ $pin['time'] }}<br>
                Batch: {{ $purchase->batch_ref }}
            </div>
        </div>
    @endforeach

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>