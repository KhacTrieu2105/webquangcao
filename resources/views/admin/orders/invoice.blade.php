<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn {{ $order->order_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container" style="max-width:800px;">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h3 class="fw-bold mb-0">ADMARKET OOH</h3>
            <small class="text-muted">HÓA ĐƠN ĐẶT THUÊ VỊ TRÍ QUẢNG CÁO</small>
        </div>
        <div class="text-end">
            <div class="fw-bold">Mã đơn: {{ $order->order_code }}</div>
            <small>Ngày: {{ $order->created_at->format('d/m/Y') }}</small>
        </div>
    </div>
    <p><strong>Khách hàng:</strong> {{ $order->customer_name }} | {{ $order->customer_phone }} | {{ $order->customer_email }}</p>
    <p><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>
    <table class="table table-bordered small mt-3">
        <thead><tr><th>Vị trí quảng cáo</th><th>Thời gian</th><th class="text-end">Thành tiền</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->board_name }} ({{ $item->board_code }})</td>
                <td>{{ $item->start_date->format('d/m/Y') }} - {{ $item->end_date->format('d/m/Y') }}</td>
                <td class="text-end">{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="text-end">
        <div>Tạm tính: {{ number_format($order->subtotal, 0, ',', '.') }}đ</div>
        <div>Phí dịch vụ: {{ number_format($order->service_fee, 0, ',', '.') }}đ</div>
        <div>Giảm giá: -{{ number_format($order->discount_amount, 0, ',', '.') }}đ</div>
        <h5>Tổng thanh toán: {{ number_format($order->total_amount, 0, ',', '.') }}đ</h5>
    </div>
    <button onclick="window.print()" class="btn btn-primary btn-sm d-print-none mt-3">In hóa đơn</button>
</div>
</body>
</html>
