<!DOCTYPE html>
<html>
<head>
    <title>Order Confirmation</title>
</head>
<body>
    <h2>Order Confirmation</h2>

    <p>Thank you for your order!</p>

    <p><strong>Name:</strong> {{ $order['name'] }}</p>
    <p><strong>Email:</strong> {{ $order['email'] }}</p>
    <p><strong>Address:</strong> {{ $order['address'] }}</p>
    <p><strong>Brand:</strong> {{ $order['brand'] }}</p>
    <p><strong>Model:</strong> {{ $order['model'] }}</p>
</body>
</html>