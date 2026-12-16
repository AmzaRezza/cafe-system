<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process Order #{{ $order->id }} - Staff</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white fw-bold">
            Process Order #{{ $order->id }} (Calculate Price &amp; Update Status)
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-light p-3 rounded border mb-4">
                <p class="mb-1"><strong>Customer:</strong> {{ $order->customer->name }}</p>
                <p class="mb-1"><strong>Menu Item:</strong> {{ $order->menu_item }}</p>
                <p class="mb-1"><strong>Quantity:</strong> <span id="orderQty">{{ $order->quantity }}</span></p>
                <p class="mb-1"><strong>Order Type:</strong> {{ $order->order_type }}</p>
                <p class="mb-0"><strong>Notes:</strong> {{ $order->notes ?? 'None' }}</p>
            </div>

            <form action="/process-order/{{ $order->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Unit Price (RM)</label>
                    <input
                        type="number"
                        step="0.01"
                        min="0.10"
                        id="unitPrice"
                        name="unit_price"
                        class="form-control"
                        value="{{ old('unit_price', $order->unit_price > 0 ? $order->unit_price : '') }}"
                        placeholder="e.g. 6.50"
                        required
                    >
                </div>

                <div class="alert alert-info py-2">
                    Calculated Total Price: <strong id="calculatedTotal">RM {{ number_format($order->total_price, 2) }}</strong>
                </div>

                <div class="mb-4">
                    <label class="form-label">Order Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Pending" {{ $order->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Preparing" {{ $order->status === 'Preparing' ? 'selected' : '' }}>Preparing</option>
                        <option value="Finish" {{ $order->status === 'Finish' ? 'selected' : '' }}>Finish</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/" class="btn btn-secondary">Back</a>
                    <button class="btn btn-success">Save &amp; Notify Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const qty = parseFloat(document.getElementById('orderQty').innerText);
    const unitPriceInput = document.getElementById('unitPrice');
    const totalDisplay = document.getElementById('calculatedTotal');

    unitPriceInput.addEventListener('input', function () {
        const price = parseFloat(this.value) || 0;
        const total = (qty * price).toFixed(2);
        totalDisplay.innerText = 'RM ' + total;
    });
</script>

</body>
</html>
