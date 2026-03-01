<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; color: #333; line-height: 1.5; font-size: 11px; }
        .container { padding: 20px; }
        
        /* Nagłówek */
        .header-table { width: 100%; border: none; margin-bottom: 40px; }
        .invoice-title { font-size: 24px; color: #0d6efd; font-weight: bold; }
        
        /* Dane stron */
        .details-table { width: 100%; margin-bottom: 30px; }
        .details-table td { width: 50%; vertical-align: top; }
        .section-title { font-weight: bold; text-transform: uppercase; border-bottom: 1px solid #eee; margin-bottom: 5px; padding-bottom: 3px; color: #666; }

        /* Tabela główna */
        .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th { background: #f8f9fa; border-bottom: 2px solid #dee2e6; padding: 10px; text-align: left; }
        .items-table td { padding: 10px; border-bottom: 1px solid #eee; }

        /* Podsumowanie */
        .summary-wrapper { margin-top: 30px; width: 100%; }
        .summary-table { width: 40%; margin-left: auto; border-collapse: collapse; }
        .summary-table td { padding: 5px 10px; }
        .total-row { background: #0d6efd; color: white; font-weight: bold; font-size: 14px; }

        /* Podpisy */
        .signature-table { width: 100%; margin-top: 60px; }
        .signature-line { border-top: 1px solid #ccc; width: 80%; margin: 0 auto; margin-top: 40px; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <table class="header-table">
            <tr>
                <td>
                    <div class="invoice-title">FAKTURA VAT</div>
                    <div style="font-size: 14px;">nr {{ $invoice->invoice_number ?? $invoice->id }}</div>
                </td>
                <td style="text-align: right;">
                    <div>Data wystawienia: <strong>{{ $invoice->date_delivered }}</strong></div>
                    <div>Data sprzedaży: <strong>{{ $invoice->date_sold }}</strong></div>
                </td>
            </tr>
        </table>

        <table class="details-table">
            <tr>
                <td>
                    <div class="section-title">Sprzedawca</div>
                    <strong>{{ $userData['name'] }}</strong><br>
                    {{ $userData['address'] ?? 'ul. Przykładowa 123' }}<br>
                </td>
                <td>
                    <div class="section-title">Nabywca</div>
                    <strong>{{ $invoice->customer->name }} {{ $invoice->customer->lastName }}</strong><br>
                    {{ $invoice->customer->address }}
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Lp.</th>
                    <th>Nazwa towaru lub usługi</th>
                    <th>Netto</th>
                    <th>VAT</th>
                    <th>Wartość VAT</th>
                    <th>Brutto</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $vatValue = $invoice->price * ($invoice->vat / 100);
                    $totalBrutto = $invoice->price + $vatValue;
                @endphp
                <tr>
                    <td>1</td>
                    <td>{{ $invoice->product_name }}</td>
                    <td>{{ number_format($invoice->price, 2, ',', ' ') }} PLN</td>
                    <td>{{ $invoice->vat }}%</td>
                    <td>{{ number_format($vatValue, 2, ',', ' ') }} PLN</td>
                    <td>{{ number_format($totalBrutto, 2, ',', ' ') }} PLN</td>
                </tr>
            </tbody>
        </table>

        <div class="summary-wrapper">
            <table class="summary-table">
                <tr>
                    <td>Suma Netto:</td>
                    <td style="text-align: right;">{{ number_format($invoice->price, 2, ',', ' ') }} PLN</td>
                </tr>
                <tr>
                    <td>Suma VAT ({{ $invoice->vat }}%):</td>
                    <td style="text-align: right;">{{ number_format($vatValue, 2, ',', ' ') }} PLN</td>
                </tr>
                <tr class="total-row">
                    <td>RAZEM:</td>
                    <td style="text-align: right;">{{ number_format($totalBrutto, 2, ',', ' ') }} PLN</td>
                </tr>
            </table>
        </div>

        <p style="margin-top: 20px;">
            Słownie: <strong>{{ $totalBrutto }} PLN</strong> (możesz tu dodać helper do zamiany liczb na słowa)
        </p>

        <table class="signature-table">
            <tr>
                <td class="text-center">
                    <div class="signature-line"></div>
                    <div style="margin-top: 5px;">Osoba upoważniona do wystawienia</div>
                </td>
                <td class="text-center">
                    <div class="signature-line"></div>
                    <div style="margin-top: 5px;">Osoba upoważniona do odbioru</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>