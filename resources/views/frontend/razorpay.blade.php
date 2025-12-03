<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h3>Payment</h3>
    <form method="POST" action="{{route('razorpay.payment')}}">
        @csrf
        Amount<input type="text" name="amount">
        <button type="submit">Pay</button>
    </form>
</body>
</html>