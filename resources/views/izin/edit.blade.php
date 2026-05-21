<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Form Izin Keluar Kantor</title>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            min-height:100vh;
            background:
            linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)),
            url('https://i.pinimg.com/1200x/29/7b/d0/297bd0b50f09e0b465041f6e2b793cdf.jpg');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;
            padding:30px;
        }

        .container{
            width:100%;
            max-width:550px;

            background:rgba(255,255,255,0.95);

            backdrop-filter:blur(8px);

            padding:35px;

            border-radius:25px;

            box-shadow:0 15px 40px rgba(0,0,0,0.2);

            animation:fadeIn 0.7s ease;
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(20px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        .logo{
            width:85px;
            height:85px;

            margin:auto;
            margin-bottom:20px;

            border-radius:50%;

            background:linear-gradient(135deg,#0d6efd,#36c2ff);

            display:flex;
            justify-content:center;
            align-items:center;

            color:white;
            font-size:40px;

            box-shadow:0 5px 15px rgba(13,110,253,0.3);
        }

        h2{
            text-align:center;
            color:#222;
            margin-bottom:8px;
            font-size:30px;
        }

        .subtitle{
            text-align:center;
            color:gray;
            margin-bottom:30px;
            font-size:14px;
        }

        .input-group{
            margin-bottom:20px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#333;
        }

        .input-box{
            position:relative;
        }

        .input-box i{
            position:absolute;
            left:15px;
            top:50%;
            transform:translateY(-50%);
            color:#0d6efd;
            font-size:18px;
        }

        input,
        textarea{
            width:100%;
            padding:14px 14px 14px 45px;

            border:1px solid #dcdcdc;

            border-radius:12px;

            outline:none;

            font-size:15px;

            transition:0.3s;
        }

        textarea{
            min-height:100px;
            resize:none;
        }

        input:focus,
        textarea:focus{
            border-color:#0d6efd;
            box-shadow:0 0 10px rgba(13,110,253,0.2);
        }

        .btn-submit{
            width:100%;

            padding:15px;

            border:none;

            border-radius:12px;

            background:linear-gradient(135deg,#0d6efd,#36c2ff);

            color:white;

            font-size:16px;

            font-weight:bold;

            cursor:pointer;

            transition:0.3s;
        }

        .btn-submit:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 20px rgba(13,110,253,0.3);
        }

        .btn-submit i{
            margin-right:8px;
        }

        .footer-text{
            text-align:center;
            margin-top:20px;
            color:gray;
            font-size:13px;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="logo">
        <i class="bi bi-building-fill-check"></i>
    </div>

    <h2>Edit Form Izin Keluar Kantor</h2>

    <div class="subtitle">
        Badan Pusat Statistik Kabupaten Lahat
    </div>

    <form action="/izin/update/{{ $izin->id }}" method="POST">

        @csrf
    

        <div class="input-group">

            <label>Nama Lengkap</label>

            <div class="input-box">
                <i class="bi bi-person-fill"></i>

                <input type="text"
                       name="nama"
                       value="{{ $izin->nama }}"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>

        </div>

        <div class="input-group">

            <label>NIP</label>

            <div class="input-box">
                <i class="bi bi-credit-card-2-front-fill"></i>

                <input type="text"
                       name="nip"
                       value="{{ $izin->nip }}"
                       placeholder="Masukkan NIP"
                       required>
            </div>

        </div>

        <div class="input-group">

            <label>Alasan Izin</label>

            <div class="input-box">
                <i class="bi bi-chat-left-text-fill"></i>

                <textarea name="alasan"
                          placeholder="Masukkan alasan izin"
                          required>{{ $izin->alasan }}</textarea>
            </div>

        </div>

        <div class="input-group">

            <label>Tanggal</label>

            <div class="input-box">
                <i class="bi bi-calendar-event-fill"></i>

                <input type="date"
                       name="tanggal"
                       value="{{ $izin->tanggal }}"
                       required>
            </div>

        </div>

        <div class="input-group">

            <label>Jam Keluar</label>

            <div class="input-box">
                <i class="bi bi-box-arrow-right"></i>

                <input type="time"
                       name="jam_keluar"
                       value="{{ $izin->jam_keluar }}"
                       required>
            </div>

        </div>

        <div class="input-group">

            <label>Jam Kembali</label>

            <div class="input-box">
                <i class="bi bi-box-arrow-in-left"></i>

                <input type="time"
                       name="jam_kembali"
                       value="{{ $izin->jam_kembali }}">
            </div>

        </div>

        <button type="submit" class="btn-submit">

            <i class="bi bi-save-fill"></i>

            Update Data

        </button>

    </form>

    <div class="footer-text">
        © 2026 Aplikasi Izin Kantor
    </div>

</div>

</body>
</html>