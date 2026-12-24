// Prints one order's bill through a hidden frame (not blocked as a pop-up)
function printBill(order, onClose) {
    const frame = document.body.appendChild(document.createElement('iframe'));
    frame.style.cssText = 'position:fixed;width:0;height:0;border:0';
    const doc = frame.contentDocument;
    const add = (parent, tag, text = '') => {
        const el = parent.appendChild(doc.createElement(tag));
        el.textContent = text;
        return el;
    };
    const money = value => Number(value).toFixed(2);

    add(doc.head, 'style', 'body{font-family:sans-serif;padding:16px}table{width:100%;border-collapse:collapse;margin:12px 0}th,td{border:1px solid #999;padding:6px;text-align:left}.right{text-align:right}');
    add(doc.body, 'h2', `Bill #${order.id}`);
    add(doc.body, 'div', `${order.customer.name} (${order.customer.email})`);
    add(doc.body, 'div', new Date(order.created_at).toLocaleString());

    const table = add(doc.body, 'table');
    const head = add(table, 'tr');
    ['Product', 'Qty', 'Price', 'Tax', 'Total'].forEach(t => add(head, 'th', t));
    order.items.forEach(i => {
        const row = add(table, 'tr');
        [i.product.name, i.quantity, money(i.unit_price), money(i.line_tax), money(i.line_total)]
            .forEach(t => add(row, 'td', t));
    });

   const roundOff = Math.round(Number(order.grand_total)) - Number(order.grand_total);

    [
        ['Subtotal', order.subtotal],
        ['Tax', order.tax_total],
        ['Grand total', order.grand_total],
        ['Round Off', roundOff],
        ['Paid', Math.round(Number(order.grand_total))]
    ].forEach(([name, value]) => {
        const formatted = `${Number(value) >= 0 && name === 'Round Off' ? '+' : ''}${money(value)}`;
        add(doc.body, 'div', `${name}: ${formatted}`).className = 'right';
    });

    // Fires after printing and also after Cancel
    frame.contentWindow.onafterprint = () => setTimeout(() => {
        frame.remove();
        if (onClose) onClose();
    });
    frame.contentWindow.focus();
    frame.contentWindow.print();
}