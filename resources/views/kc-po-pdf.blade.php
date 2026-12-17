<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kape Carreto — Purchase Order Summary</title>
    <style>
        body { font-family: Arial, sans-serif; color: #2A1E17; margin: 32px; }
        h1 { margin: 0 0 4px; font-size: 22px; }
        p.meta { margin: 0 0 20px; color: #6D5B4C; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { border: 1px solid #D5C9BA; padding: 10px; text-align: left; }
        th { background: #F4EFE8; font-weight: bold; }
        .no-print { margin-bottom: 18px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print">
        <button onclick="window.print()" style="padding:8px 16px;background:#6B442A;color:#fff;border:0;border-radius:6px;cursor:pointer;font-weight:bold;">
            Print / Save as PDF
        </button>
    </div>

    <h1>Kape Carreto — Purchase Orders Summary</h1>
    <p class="meta">{{ $setting->cart_location ?? 'Calapan City, Oriental Mindoro' }} · Generated {{ now()->format('Y-m-d H:i') }} · By {{ $actor->name }} ({{ strtoupper($actor->role) }})</p>

    <table>
        <thead>
            <tr>
                <th>PO Number</th>
                <th>Supplier Name</th>
                <th>List of Items (Item Name | Qty)</th>
                <th>Total Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pos as $po)
                <tr>
                    <td><strong>{{ $po->po_number }}</strong></td>
                    <td>{{ $po->supplier->name ?? 'N/A' }}</td>
                    <td>{{ $po->items_summary }}</td>
                    <td>P{{ number_format($po->total_amount, 2) }}</td>
                    <td>{{ strtoupper($po->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>