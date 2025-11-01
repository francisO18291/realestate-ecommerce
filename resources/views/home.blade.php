<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroHub Wholesale - Affordable Electronics in Bulk</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background-color: #f8f9fa;
        }
        header {
            background: #0d6efd;
            color: white;
            padding: 20px 50px;
            text-align: center;
        }
        nav a {
            color: white;
            margin: 0 15px;
            font-weight: bold;
            text-decoration: none;
        }
        .hero {
            background: url('{{ asset('images/electronics-banner.jpg') }}') center/cover no-repeat;
            height: 60vh;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.5);
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            color:gold;
        }
        .hero p {
            font-size: 1.2rem;
            color:red;
        }
        .btn-shop {
            background: #ffc107;
            padding: 10px 25px;
            color: #000;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }
        .features {
            display: flex;
            justify-content: space-around;
            margin: 50px 0;
            text-align: center;
        }
        .feature {
            background: white;
            padding: 30px;
            width: 30%;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        footer {
            background: #212529;
            color: #aaa;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>

    <header>
        <h1>ElectroHub Wholesale</h1>
        <nav>
            <a href="{{ url('/') }}">Home</a>
            <a href="{{ url('/products') }}">Shop</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        </nav>
    </header>

    <section class="hero">
        <h1>Wholesale Electronics Made Easy</h1>
        <p>Buy in bulk. Save more. Delivered across Kenya.</p>
        <a href="{{ url('/products') }}" class="btn-shop">Shop Now</a>
    </section>

    <section class="features">
        <div class="feature">
            <h3>📦 Bulk Orders</h3>
            <p>Order large quantities at discounted prices for your business or shop.</p>
        </div>
        <div class="feature">
            <h3>🚚 Fast Delivery</h3>
            <p>We deliver across Kenya within 2–5 business days.</p>
        </div>
        <div class="feature">
            <h3>💳 Secure Payments</h3>
            <p>Pay via M-Pesa, PayPal, or bank transfer with full order tracking.</p>
        </div>
    </section>

    <footer>
        <p>&copy; {{ date('Y') }} ElectroHub Wholesale | All Rights Reserved</p>
    </footer>

</body>
</html>