<html>
    <body>
      <h1>Order Report</h1>
      <table>
        <thead>
          <tr>
            <th>Customer Name</th>
            <th>Customer Email</th>
            <th>Product Name</th>
            <th>Quantity</th>
            <th>Price Per Quantity</th>
            <th>Total Price with Tax</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($orders as $order)
            <tr>
              <td>{{ $order->customer_name }}</td>
              <td>{{ $order->customer_email }}</td>
              <td>{{ $order->product_name }}</td>
              <td>{{ $order->quantity }}</td>
              <td>{{ $order->price_per_quantity }}</td>
              <td>{{ $order->total_price_with_tax }}</td>
            </tr>
          @endforeach
        </tbody>
    </body>
</html>