<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Y2K Fashion</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f5f5f5;
            color:#111;
        }

        nav{
            background:white;
            padding:20px 8%;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:sticky;
            top:0;
            box-shadow:0 2px 10px rgba(0,0,0,0.05);
        }

        .logo{
            font-size:28px;
            font-weight:700;
            letter-spacing:2px;
        }

        nav ul{
            display:flex;
            list-style:none;
            gap:30px;
        }

        nav ul li a{
            text-decoration:none;
            color:#111;
            font-weight:500;
        }

        .hero{
            height:60vh;
            background:url('https://images.unsplash.com/photo-1529139574466-a303027c1d8b') center/cover;
            display:flex;
            align-items:center;
            justify-content:center;
            text-align:center;
            color:white;
        }

        .hero h1{
            font-size:60px;
            background:rgba(0,0,0,0.4);
            padding:20px 40px;
            border-radius:20px;
        }

        .container{
            width:90%;
            margin:auto;
            padding:60px 0;
        }

        .products{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:30px;
        }

        .card{
            background:white;
            border-radius:20px;
            overflow:hidden;
            transition:0.3s;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .card:hover{
            transform:translateY(-10px);
        }

        .card img{
            width:100%;
            height:320px;
            object-fit:cover;
        }

        .card-content{
            padding:20px;
        }

        .brand{
            color:gray;
            font-size:14px;
        }

        .price{
            margin-top:10px;
            font-size:20px;
            font-weight:600;
        }

        footer{
            background:black;
            color:white;
            text-align:center;
            padding:30px;
            margin-top:50px;
        }

    </style>
</head>
<body>

@include('components.navbar')

<div class="hero">
    <h1>Y2K STREETWEAR</h1>
</div>

<div class="container">
    @yield('content')
</div>

@include('components.footer')

</body>
</html>