<?php use App\Models\Customers; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="h3 mb-3">Order History</h1>

   <form id="searchForm" class="d-flex gap-2 mb-3">
    <select id="email" class="form-select" aria-label="Customer email">
        <option value="">All customers</option>
        @foreach ($customers as $customer)
            <option value="{{ $customer->email }}">{{ $customer->email }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary" id="search">Search</button>
    <button type="button" class="btn btn-outline-secondary" id="reset">Reset</button>
    <a href="{{ url('/order') }}" class="btn btn-outline-dark">Back</a>
</form>

    <div id="summary" class="mb-2 fw-bold"></div>

    <div class="table-responsive">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Order #</th><th>Customer</th><th>Date</th><th>Products (qty × price)</th>
                    <th>Subtotal</th><th>Tax</th><th>Grand total</th><th>Paid</th><th>Print</th>
                </tr>
            </thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
</div>

<script src="{{ asset('js/print-bill.js') }}"></script>
<script>
const $ = id => document.getElementById(id);
const money = value => Number(value).toFixed(2);

async function loadOrders() {
    $('search').disabled = true;
    $('rows').replaceChildren();
    $('summary').textContent = 'Loading...';

    try {
        const query = new URLSearchParams({ email: $('email').value.trim() });
        const response = await fetch(`{{ url('/api/orders/history') }}?${query}`, {
            headers: { Accept: 'application/json' },
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message);

        const { orders } = result.data;
        $('summary').textContent = `${orders.length} order(s)`;

        orders.forEach(order => {
            const row = $('rows').insertRow();
            const items = order.items
                .map(i => `${i.product.name} (${i.quantity} × ${money(i.unit_price)})`)
                .join('\n');

            [
                order.id,
                `${order.customer.name} (${order.customer.email})`,
                new Date(order.created_at).toLocaleString(),
                items,
                money(order.subtotal),
                money(order.tax_total),
                money(order.grand_total),
                money(order.paid_amount),
               
            ].forEach(value => row.insertCell().textContent = value);

            row.cells[3].style.whiteSpace = 'pre-line';

            const button = document.createElement('button');
            button.className = 'btn btn-sm btn-outline-primary';
            button.textContent = 'Print';
            button.onclick = () => printBill(order);
            row.insertCell().appendChild(button);
        });
    } catch (error) {
        $('summary').textContent = error.message;
    } finally {
        $('search').disabled = false;
    }
}

$('searchForm').addEventListener('submit', e => {
    e.preventDefault();
    loadOrders();
});
loadOrders();

$('reset').addEventListener('click', () => {
    $('email').value = '';
    loadOrders();
});
</script>
</body>
</html>