<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Izin Kantor</title>

    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .container{
            background: white;
            width: 450px;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .logo{
            width: 90px;
            margin-bottom: 20px;
        }

        h1{
            color: #333;
            margin-bottom: 15px;
            font-size: 28px;
        }

        p{
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .btn{
            display: inline-block;
            padding: 14px 30px;
            background: linear-gradient(135deg, #007bff, #00c6ff);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 18px;
            transition: 0.3s;
        }

        .btn:hover{
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .footer{
            margin-top: 25px;
            font-size: 13px;
            color: #888;
        }
    </style>
</head>
<body>

    <div class="container">

        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
        class="logo">

        <h1>KULKAS (Aku Lapor Keluar Kantor Kepada Atasan)</h1>

        <p>
            Badan Pusat Statistik Kabupaten Lahat.
        </p>

        <a href="/izin" class="btn">
            Masuk ke Data Izin
        </a>

        <div class="footer">
            © 2026 Aplikasi Izin Kantor
        </div>

    </div>

</body>
</html>