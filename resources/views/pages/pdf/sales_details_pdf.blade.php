<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sales Details Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        crossorigin="anonymous">
    <style>
        {!! file_get_contents(resource_path('views/pdf/style.css')) !!}
    </style>
</head>

<body style="font-size:12px">
    {{-- Header --}}
    @include('pages.pdf.partials.header_pdf')

    <div class="text-center">
        <h5 class="pdf_title">Sales Details Report</h5>
        @if ($from_date == $to_date)
            <p>{{ \Carbon\Carbon::parse($from_date)->translatedFormat('d F Y') }}</p>
        @else
            <p>From {{ \Carbon\Carbon::parse($from_date)->translatedFormat('d F Y') }} to
                {{ \Carbon\Carbon::parse($to_date)->translatedFormat('d F Y') }}</p>
        @endif
    </div>

    <table class="table table-bordered table-striped table-sm table-hover">
        <thead class="text-center report-header">
            <tr>
                <th>Date</th>
                <th>Invoice No</th>
                <th>Customer</th>
                <th>Product</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Pur Price</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Total</th>
                <th class="text-end">Paid</th>
                <th class="text-end">Profit</th>
            </tr>
        </thead>
        <tbody>
            @php
                $sum_total_qty = 0;
                $sum_total_pur = 0;
                $sum_total_up = 0;
                $sum_total_amount = 0;
                $sum_total_paid = 0;
                $sum_total_profit = 0;
            @endphp
            @forelse ($sales as $row)
            <tr>
                <td>{{ \Carbon\Carbon::parse($row->date)->format('Y-m-d') }}</td>
                <td>{{ $row->invoice_no }}</td>
                <td>{{ $row->customer_name }}</td>
                <td>{{ $row->product_name }}</td>
                <td style="text-align: right;">{{ number_format($row->quantity, 2) }}</td>
                <td style="text-align: right;">{{ number_format($row->purchase_price, 2) }}</td>
                <td style="text-align: right;">{{ number_format($row->unit_price, 2) }}</td>
                <td style="text-align: right;">{{ number_format($row->total_amount, 2) }}</td>
                <td style="text-align: right;">{{ number_format($row->paid_amount, 2) }}</td>
                <td style="text-align: right;">{{ number_format($row->profit, 2) }}</td>
            </tr>

                @php
                    $sum_total_qty += $row->quantity;
                    $sum_total_pur += $row->purchase_price;
                    $sum_total_up += $row->unit_price;
                    $sum_total_amount += $row->total_amount;
                    $sum_total_paid += $row->paid_amount;
                    $sum_total_profit += $row->profit;
                @endphp
            @empty
                <tr>
                    <td colspan="10" class="text-center">No sales data found.</td>
                </tr>
            @endforelse

            {{-- Totals --}}
            <tr>
                <td colspan="4" style="font-weight: bold; text-align: right;">Total</td>
                <td style="font-weight: bold; text-align: right;">{{ number_format($sum_total_qty, 2) }}</td>
                <td style="font-weight: bold; text-align: right;">{{ number_format($sum_total_pur, 2) }}</td>
                <td style="font-weight: bold; text-align: right;">{{ number_format($sum_total_up, 2) }}</td>
                <td style="font-weight: bold; text-align: right;">{{ number_format($sum_total_amount, 2) }}</td>
                <td style="font-weight: bold; text-align: right;">{{ number_format($sum_total_paid, 2) }}</td>
                <td class="" style="font-weight: bold; text-align: right;">
                    <span class="double-underline">{{ number_format($sum_total_profit, 2) }}</span>
                </td>
            </tr>
        </tbody>
    </table>

    {{-- Footer --}}
    @include('pages.pdf.partials.footer_pdf')
</body>

</html>
