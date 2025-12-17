<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <title>{{ $title ?? 'Menu Café' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        /* Background café */
        body {
            background: linear-gradient(135deg, #8B5E3C 0%, #D2B48C 50%, #F5DEB3 100%);
            background-attachment: fixed;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        /* Overlay agar konten tetap terbaca */
        .overlay-bg {
            background: rgba(255, 255, 255, 0.1); 
            backdrop-filter: blur(10px);
            min-height: 100vh;
            padding: 20px 0;
        }

        /* Header Navigation */
        .cafe-header {
            background: rgba(139, 94, 60, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }

        .cafe-logo {
            font-size: 2rem;
            font-weight: 700;
            color: #F5DEB3;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        /* Tab Navigation */
        .nav-tabs-custom {
            border: none;
            background: rgba(255,255,255,0.2);
            border-radius: 15px;
            padding: 8px;
            margin-bottom: 30px;
        }

        .nav-tabs-custom .nav-link {
            border: none;
            border-radius: 12px;
            color: #8B5E3C;
            font-weight: 500;
            padding: 12px 24px;
            margin: 0 5px;
            transition: all 0.3s ease;
            background: transparent;
        }

        .nav-tabs-custom .nav-link.active {
            background: linear-gradient(135deg, #8B5E3C, #A0522D);
            color: white;
            box-shadow: 0 4px 15px rgba(139, 94, 60, 0.4);
        }

        .nav-tabs-custom .nav-link:hover {
            background: rgba(139, 94, 60, 0.1);
            color: #8B5E3C;
        }

        /* Warna tema café */
        .btn-cafe {
            background: linear-gradient(135deg, #8B5E3C, #A0522D);
            color: white;
            border-radius: 12px;
            padding: 12px 24px;
            border: none;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 94, 60, 0.3);
        }

        .btn-cafe:hover {
            background: linear-gradient(135deg, #6f4528, #8B4513);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 94, 60, 0.4);
        }

        /* Tombol outline */
        .btn-cafe-outline {
            border: 2px solid #8B5E3C;
            color: #8B5E3C;
            border-radius: 12px;
            background: rgba(255,255,255,0.8);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-cafe-outline:hover {
            background: linear-gradient(135deg, #8B5E3C, #A0522D);
            color: white;
            transform: translateY(-2px);
        }

        /* Card menu premium */
        .menu-card {
            border-radius: 20px;
            overflow: hidden;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .menu-card img {
            height: 220px;
            width: 100%;
            object-fit: cover;
        }

        /* Content Cards */
        .content-card {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* Judul */
        .h2-title {
            font-weight: 700;
            color: #4B2E18;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        /* Price styling */
        .price-tag {
            background: linear-gradient(135deg, #8B5E3C, #A0522D);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }

        /* Category filter */
        .category-filter {
            background: rgba(255,255,255,0.8);
            border-radius: 15px;
            padding: 15px;
            margin-bottom: 25px;
        }

        /* Search box */
        .search-box {
            border-radius: 25px;
            border: 2px solid rgba(139, 94, 60, 0.3);
            padding: 12px 20px;
            background: rgba(255,255,255,0.9);
        }

        .search-box:focus {
            border-color: #8B5E3C;
            box-shadow: 0 0 0 0.2rem rgba(139, 94, 60, 0.25);
        }

        /* Stats cards */
        .stat-card {
            background: linear-gradient(135deg, rgba(139, 94, 60, 0.1), rgba(160, 82, 45, 0.1));
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            border: 1px solid rgba(139, 94, 60, 0.2);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #8B5E3C;
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

    </style>
</head>

<body>

    <div class="overlay-bg">
        <div class="container py-4">
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
