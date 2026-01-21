<!DOCTYPE html>
<html>
<head>
    <title>Daily Sales Report</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px; background-color: #f3f4f6;">
    <div style="max-width: 800px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 8px;">
        <h2 style="color: #053396; margin-top: 0;">📊 Daily Sales Report</h2>
        <p style="color: #374151; font-size: 16px;">Report Date: <strong>{{ now()->format('F d, Y') }}</strong></p>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <thead>
                <tr style="background: #f9fafb;">
                    <th style="padding: 12px; text-align: left; border: 1px solid #e5e7eb; color: #374151;">Product</th>
                    <th style="padding: 12px; text-align: center; border: 1px solid #e5e7eb; color: #374151;">Qty Sold</th>
                    <th style="padding: 12px; text-align: right; border: 1px solid #e5e7eb; color: #374151;">Unit Price</th>
                    <th style="padding: 12px; text-align: right; border: 1px solid #e5e7eb; color: #374151;">Total</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $grandTotal = 0;
                    $totalQuantity = 0;
                @endphp
                @foreach($sales as $sale)
                    @php
                        $subtotal = $sale->quantity * $sale->price;
                        $grandTotal += $subtotal;
                        $totalQuantity += $sale->quantity;
                    @endphp
                    <tr>
                        <td style="padding: 10px; border: 1px solid #e5e7eb; color: #374151;">{{ $sale->product->name }}</td>
                        <td style="padding: 10px; text-align: center; border: 1px solid #e5e7eb; color: #374151; font-weight: 600;">{{ $sale->quantity }}</td>
                        <td style="padding: 10px; text-align: right; border: 1px solid #e5e7eb; color: #374151;">${{ number_format($sale->price, 2) }}</td>
                        <td style="padding: 10px; text-align: right; border: 1px solid #e5e7eb; color: #374151; font-weight: 600;">${{ number_format($subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background: #ecfdf5; font-weight: bold;">
                    <td style="padding: 12px; text-align: left; border: 1px solid #e5e7eb; color: #059669;">Total</td>
                    <td style="padding: 12px; text-align: center; border: 1px solid #e5e7eb; color: #059669;">{{ $totalQuantity }}</td>
                    <td style="padding: 12px; border: 1px solid #e5e7eb;"></td>
                    <td style="padding: 12px; text-align: right; border: 1px solid #e5e7eb; color: #059669; font-size: 18px;">${{ number_format($grandTotal, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 30px 0;">
        <p style="color: #6b7280; font-size: 12px; text-align: center;">This is an automated daily report from your E-commerce System.</p>
    </div>
</body>
</html>