@php
    $imagePath = public_path(Storage::url($data['company_logo_one']));
    $imageDataUri = is_file($imagePath) ? 'data:' . mime_content_type($imagePath) . ';base64,' . base64_encode(file_get_contents($imagePath)) : '';
@endphp

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>POS Invoice</title>

    <style>
        @page {
            margin: 0 !important;
            padding: 0 !important;
        }

        body {
            font-family: sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            width: 225px;
            /* EXACT 3.125 inch width */
            margin: 0 auto;
            padding: 5px;
        }

        .center {
            text-align: center;
        }

        .left {
            text-align: left;
        }

        .right {
            text-align: right;
        }

        .logo {
            width: 70px;
            margin-bottom: 5px;
        }

        .title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            text-align: left;
            border-bottom: 1px dashed #000;
            padding-bottom: 3px;
        }

        table td {
            padding: 2px 0;
        }

        .totals td {
            padding: 3px 0;
            font-size: 9px;
        }

        footer {
            margin-top: 10px;
            text-align: center;
            border-top: 1px dashed #000;
            padding-top: 5px;
            font-size: 8px;
        }

        .double-underline {
            border-bottom: 2px double #000;
            display: inline-block;
            padding-bottom: 1px;
        }

        .compact * {
            line-height: 1.1;
            /* smaller spacing */
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>
    <div class="wrapper">

        <!-- COMPANY INFO -->
        {{-- <div class="center">
            <img src="{{ $imageDataUri }}" class="logo">
            <p class="title">{{ $data['company_name'] }}</p>
            <p>{{ $data['company_address'] ?? '' }}</p>
            <p>Mobile: {{ $data['company_mobile'] ?? '' }}</p>
            <p>Email: {{ $data['company_email'] ?? '' }}</p>
            <p class="title">Invoice</p>
        </div> --}}

        <div class="center compact">
            <img src="{{ $imageDataUri }}" class="logo">
            <p class="title">{{ $data['company_name'] }}</p>
            <p>{{ $data['company_address'] ?? '' }}</p>
            <p>Mobile: {{ $data['company_mobile'] ?? '' }}</p>
            <p>Email: {{ $data['company_email'] ?? '' }}</p>
            <p class="title" style="margin-top: 10px; margin-bottom: 10px;">Invoice</p>
        </div>


        <div class="line"></div>

        <!-- INVOICE HEADER -->
        <table>
            <tr>
                <td><b>Invoice:</b> {{ $stocks[0]->invoice_no }}</td>
                <td class="right"><b>Date:</b> {{ $stocks[0]->stock_date }}</td>
            </tr>
            <tr>
                <td colspan="2"><b>Customer:</b> {{ $stocks[0]->customer_finance_account->account_name }}</td>
            </tr>
            <tr>
                <td><b>Mobile:</b> {{ $stocks[0]->customer_finance_account->account_mobile }}</td>
                <td class="right"><b>Sold By:</b> {{ $done_by }}</td>
            </tr>
        </table>


        <div class="line"></div>

        <!-- PRODUCT TABLE -->
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="right">Qty</th>
                    <th class="right">Price</th>
                    <th class="right">Total</th>
                </tr>
            </thead>

            <tbody>
                @php $subTotal = 0; @endphp
                @foreach ($stocks as $item)
                    @php $subTotal += $item->stock_out_total_amount; @endphp
                    <tr>
                        <td>{{ $item->product->product_name }}</td>
                        <td class="right">{{ $item->stock_out_quantity }}</td>
                        <td class="right">{{ formatCurrency($item->stock_out_unit_price) }}</td>
                        <td class="right">{{ formatCurrency($item->stock_out_total_amount) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="line"></div>

        <!-- TOTALS -->
        <table class="totals">
            <tr>
                <td><b>Subtotal</b></td>
                <td class="right"><b>{{ formatCurrency($subTotal) }}</b></td>
            </tr>

            <tr>
                <td>Invoice Discount</td>
                <td class="right">{{ formatCurrency($stocks[0]->inv_discount) }}</td>
            </tr>

            <tr>
                <td>VAT ({{ (float) $stocks[0]->vat_rate }}%)</td>
                <td class="right">{{ formatCurrency($stocks[0]->vat_amount) }}</td>
            </tr>

            <tr>
                <td><b>Net Total</b></td>
                <td class="right"><b>{{ formatCurrency($subTotal - $stocks[0]->inv_discount + $stocks[0]->vat_amount) }}</b></td>
            </tr>

            @php
                $subTotal = $subTotal - $stocks[0]->inv_discount + $stocks[0]->vat_amount;
                $available = $ledger_with_balance[0]->running_balance ?? 0;
                $paid = $subTotal;
                $due = 0;

                if ($available < 0) {
                    $due = min(abs($available), $subTotal);
                    $paid = $subTotal - $due;
                }
            @endphp

            <tr>
                <td>Paid</td>
                <td class="right">{{ formatCurrency($paid) }}</td>
            </tr>

            <tr>
                <td><b>Return / Due</b></td>
                <td class="right"><span class="double-underline">{{ formatCurrency($due) }}</span></td>
            </tr>
        </table>

        <div class="line"></div>

        <p><b>In Words:</b> {{ numberToWord($subTotal) }}</p>

        @if ($stocks[0]->remarks)
            <p><b>Note:</b> {{ $stocks[0]->remarks }}</p>
        @endif

        <!-- FOOTER -->
        <footer>
            <p>Thank you for your purchase!</p>
            <p>*** Powered by NRB Software ***</p>
        </footer>
    </div>
</body>

</html>
