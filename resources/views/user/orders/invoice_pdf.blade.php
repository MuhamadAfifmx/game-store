<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembelian #{{ $order->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #333; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <h1>Struk Pembelian GameStore</h1>
    <p><strong>Order ID:</strong> {{ $order->id }}</p>
    <p><strong>Nama Game:</strong> {{ $order->game->title }}</p>
    <p><strong>Metode Pembayaran:</strong> {{ ucfirst($order->payment_method) }}</p>
    <p><strong>Nomor Pembayaran:</strong> {{ $order->payment_number }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    <p><strong>Tanggal Pesanan:</strong> {{ $order->created_at->format('d-m-Y H:i') }}</p>
    <hr>
    <p>Terima kasih telah berbelanja di GameStore!</p>
</body>
</html>
