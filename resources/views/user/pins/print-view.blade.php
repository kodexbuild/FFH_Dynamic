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
        }

        .page-container {
            page-break-after: always;
            padding: 5mm;
        }

        .page-container:last-child {
            page-break-after: auto;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(var(--columns), 1fr);
            gap: var(--gap);
        }

        .recharge-card {
            padding: var(--padding);
            background: #fff;
            position: relative;
            font-size: var(--font-size);
            color: #000;
            page-break-inside: avoid;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .recharge-card img {
            height: var(--logo-height);
            width: auto;
        }

        /* Top section: company + amount + logo */
        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .vendor-name {
            font-size: var(--vendor-font);
            font-weight: 600;
            color: #111;
        }

        .amount {
            font-size: var(--amount-font);
            font-weight: 800;
            color: #000;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        .card-top .logo {
            margin-left: -4px;
        }

        /* Details section */
        .card-detail {
            line-height: 1.3;
        }

        .card-detail strong {
            font-weight: 600;
        }

        .serial {
            font-size: var(--serial-font);
        }

        .pin {
            font-size: var(--pin-font);
        }

        .pin .pin {
            font-weight: 700;
        }

        .instruction {
            font-style: italic;
            font-size: var(--instr-font);
        }

        .footer {
            font-size: var(--footer-font);
        }


        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                background: #fff;
            }

            .recharge-card {
                box-shadow: none;
            }
        }
    </style>
</head>

<body>
    @php
        $cardsPerPage = $purchase->cards_per_page;
        $totalPages = ceil($purchase->quantity / $cardsPerPage);
        $networkClass = strtolower($purchase->network);

        // Get instruction based on network
        $instructions = [
            'mtn' => 'Dial *555*PIN#',
            'airtel' => 'Dial *126*PIN#',
            'glo' => 'Dial *123*PIN#',
            'etisalat' => 'Dial *222*PIN#',
            '9mobile' => 'Dial *222*PIN#',
        ];
        $instruction = $instructions[$networkClass] ?? 'Dial *312*PIN#';

        $colors = [
            'mtn' => '#FFCC00',
            'airtel' => '#E60000',
            'glo' => '#00A859',
            'etisalat' => '#00923F',
            '9mobile' => '#00923F',
        ];
        $borderColor = $colors[$networkClass] ?? '#000';

        // Dynamic adjustments based on cards per page
        if ($cardsPerPage == 40) {
            $columns = 5;
            $fontSize = '9pt';
            $padding = '8px';
            $logoHeight = '26px';
            $vendorFont = '12px';
            $amountFont = '12px';
            $detailFont = '9pt'; // Not directly used, but for reference
            $serialFont = '8.5pt';
            $pinFont = '12px';
            $instrFont = '8pt';
            $footerFont = '8pt';
            $gap = '2mm';
        } elseif ($cardsPerPage == 60) {
            $columns = 6;
            $fontSize = '8pt';
            $padding = '6px';
            $logoHeight = '22px';
            $vendorFont = '10px';
            $amountFont = '10px';
            $detailFont = '8pt';
            $serialFont = '7.5pt';
            $pinFont = '10px';
            $instrFont = '7pt';
            $footerFont = '7pt';
            $gap = '1.5mm';
        } elseif ($cardsPerPage == 80) {
            $columns = 8;
            $fontSize = '7pt';
            $padding = '4px';
            $logoHeight = '18px';
            $vendorFont = '9px';
            $amountFont = '9px';
            $detailFont = '7pt';
            $serialFont = '6.5pt';
            $pinFont = '9px';
            $instrFont = '6pt';
            $footerFont = '6pt';
            $gap = '1mm';
        } else {
            // Default fallback
            $columns = 6;
            $fontSize = '9pt';
            $padding = '8px';
            $logoHeight = '26px';
            $vendorFont = '12px';
            $amountFont = '12px';
            $detailFont = '9pt';
            $serialFont = '8.5pt';
            $pinFont = '12px';
            $instrFont = '8pt';
            $footerFont = '8pt';
            $gap = '1mm';
        }
    @endphp

    <style>
        :root {
            --columns: {{ $columns }};
            --gap: {{ $gap }};
            --padding: {{ $padding }};
            --font-size: {{ $fontSize }};
            --logo-height: {{ $logoHeight }};
            --vendor-font: {{ $vendorFont }};
            --amount-font: {{ $amountFont }};
            --serial-font: {{ $serialFont }};
            --pin-font: {{ $pinFont }};
            --instr-font: {{ $instrFont }};
            --footer-font: {{ $footerFont }};
            --border-color: {{ $borderColor }};
        }
    </style>

    @for ($page = 1; $page <= $totalPages; $page++)
        <div class="page-container">
            <div class="cards-grid">
                @foreach ($purchase->pins as $pin)
                    @if ($pin['page_number'] == $page)
                        <div class="recharge-card">
                            <!-- Header -->
                            <div class="card-top">
                                <div class="vendor-name">{{ Auth::user()->company_name }}</div>
                                <div style="display: flex; align-items: start;">
                                    <div class="amount">&#8358;{{ number_format($purchase->denomination) }}</div>

                                    @if (strtolower($purchase->network) == 'mtn')
                                        <img class="logo" src="{{ asset('images/mtn.png') }}" alt="MTN">
                                    @elseif (strtolower($purchase->network) == 'airtel')
                                        <img class="logo" src="{{ asset('images/airtel.png') }}" alt="Airtel">
                                    @elseif (strtolower($purchase->network) == 'glo')
                                        <img class="logo" src="{{ asset('images/glo.png') }}" alt="GLO">
                                    @elseif (in_array(strtolower($purchase->network), ['9mobile', 'etisalat']))
                                        <img class="logo" src="{{ asset('images/9mobile.png') }}" alt="9mobile">
                                    @endif
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="card-detail">
                                <div class="ref">Ref:
                                    {{ $pin['ref'] }}
                                </div>
                                <div class="serial">
                                    S/N:
                                    {{ $pin['serial'] }}
                                </div>
                                <div class="pin">
                                    <span> PIN:</span>
                                    <span class="pin"> {{ rtrim(chunk_split($pin['pin'], 4, '-'), '-') }}</span>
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

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>

</html>
