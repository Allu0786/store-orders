<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">


<div class="container py-4" style="max-width: 1150px">

   <div class="d-flex justify-content-between align-items-center mb-3">

    <h1 class="h3 mb-0">Create Order</h1>

    <a href="{{ route('OrderReport.index') }}"
       class="btn btn-outline-primary">
        <i class="bi bi-clock-history me-1"></i>
        Order History
    </a>

    </div>
    
    <div id="message"></div>
    <div class="row g-3">
    <div class="col-lg-9">
    
    <form id="orderForm" class="card card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="customer_id">Customer</label>
                <select id="customer_id" class="form-select" required>
                    <option value="">Select customer</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" data-email="{{ $customer->email }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Customer email</label>
                <input id="email" type="email" class="form-control" readonly>
            </div>
        </div>

       
        <div class="row g-2 mb-1 small text-muted">
            <div class="col-3">Product</div>
            <div class="col-2">Quantity</div>
            <div class="col-2">Available Qty</div>
            <div class="col-2">Price</div>
            <div class="col-2">Total</div>
            <div class="col-1"></div>
        </div>
       
        <div id="lines"></div>
        <button type="button" id="addLine" class="btn btn-outline-secondary btn-sm align-self-start">+ Add product</button>

        <div class="text-end mt-3">
            <div>Subtotal: <span id="subtotal">0.00</span></div>
            <div>Tax: <span id="tax">0.00</span></div>
            <div class="h5">Grand total: <span id="total">0.00</span></div>
            <div class="d-flex justify-content-end align-items-center gap-2 my-2">
                <label for="paid">Customer paid</label>
                <input id="paid" type="number" class="form-control" style="max-width: 140px" min="0" step="0.01" required>
                <span id="balance" class="fw-bold"></span>
            </div>
            <button class="btn btn-primary" id="submit">Generate Bill</button>
        </div>
    </form>
    <div id="bill" class="card card-body mt-3 d-none"></div>
    </div>
    <div class="col-lg-3">
        <div class="card border-warning">
            <div class="card-header">Low stock</div>
            <ul id="lowStock" class="list-group list-group-flush"></ul>
        </div>
    </div>
    </div>
</div>
<script src="{{ asset('js/print-bill.js') }}"></script>
<script>
const products = {{ \Illuminate\Support\Js::from($products) }};
const $ = id => document.getElementById(id);

function addLine() {

    const row = document.createElement('div');
    row.className = 'row g-2 mb-2 line';
  
    row.innerHTML = `
    <div class="col-3">
        <select class="form-select" required>
            <option value="">Select product</option>
        </select>
    </div>

    <div class="col-2">
        <input type="number" class="form-control qty" min="1" value="1" required>
    </div>

    <div class="col-2">
        <input type="number" class="form-control available_qty" value="0" readonly>
    </div>

    <div class="col-2">
        <input class="form-control price" value="0.00" readonly>
    </div>

    <div class="col-2">
        <input class="form-control line-total" value="0.00" readonly>
    </div>

    <div class="col-1">
        <button type="button" class="btn btn-outline-danger w-100">&times;</button>
    </div>`;

    const select = row.querySelector('select');
    products
    .filter(p => p.stock_on_hand > 0)
    .forEach(p => select.add(new Option(label(p), p.id)));
    row.querySelector('button').onclick = () => { row.remove(); updateTotals(); };
    $('lines').appendChild(row);

    updateTotals();

}

function label(p) {
    return `${p.name} (${p.code}) - ${p.price}, stock ${p.stock_on_hand}`;
}

function getItems() {
    return [...document.querySelectorAll('.line')]
        .map(row => ({
            product_id: Number(row.querySelector('select').value),
            quantity: Number(row.querySelector('.qty').value),
        }))
        .filter(item => item.product_id > 0);
}

function updateTotals() {

    let subtotal = 0, tax = 0;
    const rows = [...document.querySelectorAll('.line')];
    const selectedProducts = new Set();
    rows.forEach(row => {
    const select = row.querySelector('select');

    if (select.value) {
        if (selectedProducts.has(select.value)) {
                select.value = '';
            } else {
                selectedProducts.add(select.value);
            }
        }
    });
     rows.forEach(row => {
        const select = row.querySelector('select');

        const usedByOtherRows = new Set(
            rows
                .filter(otherRow => otherRow !== row)
                .map(otherRow => otherRow.querySelector('select').value)
                .filter(Boolean)
        );

        [...select.options].forEach(option => {
            option.disabled =
                option.value !== '' &&
                usedByOtherRows.has(option.value);
        });
    });
    rows.forEach(row => {
    const p = products.find(
            p => p.id === Number(row.querySelector('select').value)
        );
    const price = p ? Number(p.price) : 0;
    const taxvalue = p ? Number(p.tax_percentage) : 0;
    const qtyInput = row.querySelector('.qty');
    const availableQty = p ? Number(p.stock_on_hand) : 0;
    const qty = Number(qtyInput.value) || 0;
    const line = price * Number(row.querySelector('.qty').value);

    
    const taxAmount = line * taxvalue / 100;
    const lineTotal = line + taxAmount;
    
    row.querySelector('.available_qty').value = availableQty.toFixed(2);
    row.querySelector('.price').value = price.toFixed(2);
    row.querySelector('.line-total').value = lineTotal.toFixed(2);

    subtotal += line;
    if (p) {
            tax += Math.round(line * p.tax_percentage) / 100;

            qtyInput.max = availableQty;

            if (qty > availableQty) {
               alert(`Only ${availableQty} quantity is available in stock. You cannot enter more than the available quantity.`);
               qtyInput.value = availableQty;
            }
     } else {
            qtyInput.removeAttribute('max');
        }
    });
    $('subtotal').textContent = subtotal.toFixed(2);
    $('tax').textContent = tax.toFixed(2);
    $('total').textContent = (subtotal + tax).toFixed(2);

    const diff = Math.round(($('paid').value - (subtotal + tax)) * 100) / 100;
    $('balance').textContent = $('paid').value === '' ? ''
        : diff >= 0 ? `Balance: ${diff.toFixed(2)}` : `Short by: ${(-diff).toFixed(2)}`;
    $('balance').className = diff < 0 ? 'fw-bold text-danger' : 'fw-bold text-success';


    }

    async function loadLowStock() {
        const list = $('lowStock');
        const item = text => {
            const li = document.createElement('li');
            li.className = 'list-group-item';
            li.textContent = text;
            return li;
        };
        try {
            const response = await fetch("{{ url('/api/products/low-stock') }}", { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error();
            const { data } = await response.json();
            list.replaceChildren(...(data.length
                ? data.map(p => item(`${p.name} (${p.code}): ${p.stock_on_hand} left`))
                : [item('No low stock products')]));
        } catch {
            list.replaceChildren(item('Could not load low stock'));
        }
    }

    function showBill(order) {
    printBill(order, () => window.location.replace(window.location.pathname));
        }



function showMessage(type, lines) {
    const box = document.createElement('div');
    box.className = `alert alert-${type}`;
    lines.forEach(text => box.appendChild(document.createElement('div')).textContent = text);
    $('message').replaceChildren(box);
}

$('addLine').onclick = addLine;
$('customer_id').addEventListener('change', e => {
    $('email').value = e.target.selectedOptions[0].dataset.email || '';
});
$('orderForm').addEventListener('input', updateTotals);

$('orderForm').addEventListener('submit', async e => {
    e.preventDefault();
    const items = getItems();
    if (!items.length) return showMessage('danger', ['Add at least one product.']);

    $('submit').disabled = true;
    try {
        const response = await fetch("{{ url('/api/orders') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                customers_id: Number($('customer_id').value),
                items,
                paid_amount: Number($('paid').value),
            }),
        });
        const result = await response.json();

        if (!response.ok) {
            const errors = result.errors ? Object.values(result.errors).flat() : [result.message];
            return showMessage('danger', errors);
        }

       const order = result.data ?? result.order ?? result;

        if (!order.customer) {
            showMessage('warning', [
                `Order #${order.id} saved, but customer details could not be loaded.`
            ]);
            return;
        }

        showBill(order);
        loadLowStock();
        $('orderForm').reset();
        $('lines').replaceChildren();
        addLine();
        updateTotals();
        const selects = [...document.querySelectorAll('.line select')];
        const chosen = selects.map(s => s.value).filter(Boolean);

        selects.forEach(select => {
            [...select.options].forEach(option => {
                option.disabled = option.value !== ''
                    && option.value !== select.value
                    && chosen.includes(option.value);
            });
        });
    } catch (error) {
        showMessage('danger', ['Could not confirm the order. Check whether it was saved before retrying.']);
    } finally {
        $('submit').disabled = false;
    }
});

addLine();
loadLowStock();
</script>
</body>
</html>