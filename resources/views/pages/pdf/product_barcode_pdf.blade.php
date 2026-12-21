<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Barcode</title>
    <style>
        @page {
            size: 3in 2in; /* Page size: 3 inches width, 2 inches height */
            margin: 0; /* Remove margins */
        }
        body {
            width: 3in;
            height: 2in;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            font-size: 12px;
            font-family: Arial, sans-serif;
            position: relative;
        }
        .barcode-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="barcode-container">
        <p>{{ $productBarcode }}</p>
        <p>{!! DNS1D::getBarcodeHTML($productBarcode, 'C128', 1.5, 30, 'black') !!}</p>
    </div>
</body>
</html>
