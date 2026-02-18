<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Recharge Cards - {{ $purchase->batch_ref }}</title>
    <style>
        @page {
            size: {{ strtolower($purchase->paper_size) }};
            margin: 10mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .page-container {
            page-break-after: always;
            width: 100%;
        }

        .page-container:last-child {
            page-break-after: auto;
        }

        .cards-grid {
            width: 100%;
        }

        .cards-grid::after {
            content: "";
            display: table;
            clear: both;
        }

        @php
            $cardsPerPage = $purchase->cards_per_page;

            if ($cardsPerPage == 40) {
                $columns = 5;
                $cardWidth = '19%';
                $fontSize = '9pt';
                $padding = '6px';
                $logoHeight = '24px';
                $vendorFont = '11px';
                $amountFont = '11px';
                $serialFont = '8pt';
                $pinFont = '11px';
                $instrFont = '7.5pt';
                $footerFont = '7.5pt';
                $margin = '1%';
            } elseif ($cardsPerPage == 60) {
                $columns = 6;
                $cardWidth = '15.66%';
                $fontSize = '8pt';
                $padding = '5px';
                $logoHeight = '20px';
                $vendorFont = '10px';
                $amountFont = '10px';
                $serialFont = '7pt';
                $pinFont = '10px';
                $instrFont = '7pt';
                $footerFont = '7pt';
                $margin = '0.8%';
            } elseif ($cardsPerPage == 80) {
                $columns = 8;
                $cardWidth = '11.75%';
                $fontSize = '7pt';
                $padding = '4px';
                $logoHeight = '16px';
                $vendorFont = '8px';
                $amountFont = '8px';
                $serialFont = '6.5pt';
                $pinFont = '8px';
                $instrFont = '6pt';
                $footerFont = '6pt';
                $margin = '0.5%';
            } else {
                $columns = 6;
                $cardWidth = '15.66%';
                $fontSize = '9pt';
                $padding = '6px';
                $logoHeight = '22px';
                $vendorFont = '11px';
                $amountFont = '11px';
                $serialFont = '8pt';
                $pinFont = '11px';
                $instrFont = '7.5pt';
                $footerFont = '7.5pt';
                $margin = '0.8%';
            }

            $networkClass = strtolower($purchase->network);
            $colors = [
                'mtn' => '#FFCC00',
                'airtel' => '#E60000',
                'glo' => '#00A859',
                'etisalat' => '#00923F',
                '9mobile' => '#00923F',
            ];
            $borderColor = $colors[$networkClass] ?? '#000';
        @endphp

        .recharge-card {
            float: left;
            width: {{ $cardWidth }};
            margin: 0 {{ $margin }} {{ $margin }} 0;
            padding: {{ $padding }};
            background: #fff;
            font-size: {{ $fontSize }};
            color: #000;
            page-break-inside: avoid;
            border: 1px solid {{ $borderColor }};
        }

        .recharge-card:nth-child({{ $columns }}n) {
            margin-right: 0;
        }

        .recharge-card img {
            height: {{ $logoHeight }};
            width: auto;
        }

        .card-top {
            width: 100%;
            margin-bottom: 4px;
        }

        .card-top table {
            width: 100%;
            border-collapse: collapse;
        }

        .vendor-name {
            font-size: {{ $vendorFont }};
            font-weight: 600;
            color: #111;
            text-align: left;
        }

        .amount-logo {
            text-align: right;
            white-space: nowrap;
        }

        .amount {
            font-size: {{ $amountFont }};
            font-weight: 800;
            color: #000;
            display: inline-block;
            vertical-align: middle;
        }

        .logo {
            display: inline-block;
            vertical-align: middle;
            margin-left: 2px;
        }

        .card-detail {
            line-height: 1.4;
        }

        .card-detail > div {
            margin: 2px 0;
        }

        .ref {
            font-size: {{ $serialFont }};
        }

        .serial {
            font-size: {{ $serialFont }};
        }

        .pin-row {
            font-size: {{ $pinFont }};
            margin: 3px 0;
        }

        .pin-value {
            font-weight: 700;
        }

        .instruction {
            font-style: italic;
            font-size: {{ $instrFont }};
            margin-top: 3px;
        }

        .footer {
            font-size: {{ $footerFont }};
            margin-top: 3px;
        }
    </style>
</head>
<body>
    @php
        $totalPages = ceil($purchase->quantity / $cardsPerPage);

        $instructions = [
            'mtn' => 'Dial *555*PIN#',
            'airtel' => 'Dial *126*PIN#',
            'glo' => 'Dial *123*PIN#',
            'etisalat' => 'Dial *222*PIN#',
            '9mobile' => 'Dial *222*PIN#',
        ];
        $instruction = $instructions[$networkClass] ?? 'Dial *312*PIN#';
    @endphp

    @for ($page = 1; $page <= $totalPages; $page++)
        <div class="page-container">
            <div class="cards-grid">
                @foreach ($purchase->pins as $pin)
                    @if ($pin['page_number'] == $page)
                        <div class="recharge-card">
                            <div class="card-top">
                                <table>
                                    <tr>
                                        <td class="vendor-name">{{ Auth::user()->company_name }}</td>
                                        <td class="amount-logo">
                                            <span class="amount">₦{{ number_format($purchase->denomination) }}</span>
                                            @if (strtolower($purchase->network) == 'mtn')
                                                <img class="logo" src="{{ public_path('images/mtn.png') }}" alt="MTN">
                                            @elseif (strtolower($purchase->network) == 'airtel')
                                                <img class="logo" src="{{ public_path('images/airtel.png') }}" alt="Airtel">
                                            @elseif (strtolower($purchase->network) == 'glo')
                                                <img class="logo" src="{{ public_path('images/glo.png') }}" alt="GLO">
                                            @elseif (in_array(strtolower($purchase->network), ['9mobile', 'etisalat']))
                                                <img class="logo" src="{{ public_path('images/9mobile.png') }}" alt="9mobile">
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="card-detail">
                                <div class="ref">Ref: {{ $pin['ref'] }}</div>
                                <div class="serial">S/N: {{ $pin['serial'] }}</div>
                                <div class="pin-row">
                                    PIN: <span class="pin-value">{{ rtrim(chunk_split($pin['pin'], 4, '-'), '-') }}</span>
                                </div>
                                <div class="instruction">
                                    {{ str_replace('PIN', rtrim(chunk_split($pin['pin'], 4, '-'), '-'), $instruction) }}
                                </div>
                                <div class="footer">
                                    Date: {{ $pin['date'] }} {{ $pin['time'] }}
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endfor
</body>
</html>
