<!DOCTYPE html>
<html>
<head>
    <title>Low Stock Alert</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px; background-color: #f3f4f6;">
    <div style="max-width: 600px; margin: 0 auto; background-color: white; padding: 30px; border-radius: 8px;">
        <h2 style="color: #dc2626; margin-top: 0;">⚠️ Low Stock Alert!</h2>
        <p style="color: #374151; font-size: 16px;">The following product is running low on stock and needs your attention:</p>
        
        <div style="background: #fef2f2; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #dc2626;">
            <h3 style="margin-top: 0; color: #1f2937;">{{ $product->name }}</h3>
            <p style="margin: 5px 0;"><strong>Current Stock:</strong> <span style="color: #dc2626; font-size: 18px;">{{ $product->stock_quantity }}</span></p>
            <p style="margin: 5px 0;"><strong>Threshold:</strong> {{ $product->low_stock_threshold }}</p>
            <p style="margin: 5px 0;"><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
        </div>
        
        <p style="color: #dc2626; font-weight: bold; font-size: 16px;">📦 Please restock this product soon to avoid running out!</p>
        
        <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">
        <p style="color: #6b7280; font-size: 12px; text-align: center;">This is an automated notification from your E-commerce System.</p>
    </div>
</body>
</html>