<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care to Share - Bakti Anak, Asa untuk Orang Tua</title>

    {{-- Bootstrap 5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    {{-- Bootstrap Icon --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        /* BASE STYLES & RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #1a202c;
            overflow-x: hidden;
        }

        /* UTILITY CLASSES */
        .btn {
            padding: 12px 28px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(102, 126, 234, 0.6);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }

        /* HEADER */
        header {
            position: fixed;
            top: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 80px;
            background: rgb(255, 255, 255);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            z-index: 1000;
            animation: slideDown 0.6s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .logo {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 700;
            font-size: 1.4em;
            padding: 12px 24px;
            border-radius: 15px;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: translateY(-2px);
        }

        nav {
            display: flex;
            gap: 35px;
        }

        nav a {
            text-decoration: none;
            color: #2d3748;
            font-weight: 500;
            position: relative;
            transition: color 0.3s ease;
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s ease;
        }

        nav a:hover {
            color: #667eea;
        }

        nav a:hover::after {
            width: 100%;
        }

        .admin-link {
            margin-left: 10px;
            padding: 8px 16px;
            background: #f7fafc;
            border-radius: 8px;
            font-size: 0.9em;
            color: #667eea;
            font-weight: 600;
        }

        .admin-link:hover {
            background: #667eea;
            color: white;
        }

        /* HERO SECTION */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 120px 80px 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 800px;
            height: 800px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-30px) rotate(10deg);
            }
        }

        .hero-content {
            flex: 1;
            z-index: 2;
            animation: fadeInLeft 0.8s ease;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-content h1 {
            font-size: 3.5em;
            color: white;
            margin-bottom: 20px;
            line-height: 1.2;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .hero-content p {
            font-size: 1.3em;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 40px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
        }

        .hero-image {
            flex: 1;
            display: flex;
            justify-content: center;
            z-index: 2;
            animation: fadeInRight 0.8s ease;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-image img {
            max-width: 500px;
            filter: drop-shadow(0 10px 40px rgba(0, 0, 0, 0.3));
            animation: floatImage 3s ease-in-out infinite;
        }

        @keyframes floatImage {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        /* SECTION STYLES */
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: 2.5em;
            color: #2d3748;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }

        .section-header h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 2px;
        }

        .section-header p {
            font-size: 1.1em;
            color: #4a5568;
            max-width: 700px;
            margin: 20px auto 0;
        }

        /* ABOUT SECTION */
        .about {
            background: white;
            padding: 100px 80px;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 50px;
        }

        .feature-card {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            padding: 35px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }

        .feature-icon {
            font-size: 3em;
            margin-bottom: 20px;
            display: inline-block;
            animation: bounce 2s ease infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .feature-card h3 {
            color: #2d3748;
            font-size: 1.3em;
            margin-bottom: 15px;
        }

        .feature-card p {
            color: #4a5568;
            line-height: 1.6;
        }

        /* DASHBOARD SECTION */
        .dashboard {
            background: linear-gradient(135deg, #f7fafc 0%, #e6f0ff 100%);
            padding: 100px 80px;
        }

        .dashboard-content {
            background: white;
            border-radius: 25px;
            padding: 50px;
            box-shadow: 0 10px 50px rgba(0, 0, 0, 0.1);
            max-width: 1200px;
            margin: 0 auto;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 30px;
            border-radius: 15px;
            color: white;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: scale(1.05);
        }

        .stat-card h3 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .stat-card p {
            opacity: 0.9;
        }

        .chart-placeholder {
            background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
            height: 300px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 30px;
            border: 2px dashed #cbd5e0;
        }

        .chart-placeholder p {
            color: #667eea;
            font-size: 1.2em;
            font-weight: 600;
        }

        /* GALLERY SECTION */
        .gallery {
            background: white;
            padding: 100px 80px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: scale(1.05);
        }

        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
            padding: 20px;
            color: white;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }

        .gallery-cta {
            text-align: center;
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 80px;
            text-align: center;
        }

        footer p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        /* MODAL STYLES (Registration and Admin) */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 2000;
            animation: fadeInModal 0.3s ease;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeInModal {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: white;
            border-radius: 25px;
            padding: 50px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.4s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #f7fafc;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.5em;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            background: #667eea;
            color: white;
            transform: rotate(90deg);
        }

        /* FORM STYLES */
        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h2 {
            font-size: 2.2em;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #4a5568;
            font-size: 1.05em;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2d3748;
            font-weight: 500;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: 'Poppins', sans-serif;
            font-size: 1em;
            transition: all 0.3s ease;
            background: #f7fafc;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .checkbox-group {
            margin-top: 20px;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 12px;
            border-radius: 8px;
            transition: background 0.3s ease;
        }

        .checkbox-label:hover {
            background: #f7fafc;
        }

        .success-message {
            display: none;
            text-align: center;
            padding: 40px;
        }

        .success-message.active {
            display: block;
        }

        .success-icon {
            font-size: 4em;
            margin-bottom: 20px;
            animation: scaleIn 0.5s ease;
        }

        @keyframes scaleIn {
            from {
                transform: scale(0);
            }

            to {
                transform: scale(1);
            }
        }

        .success-message h3 {
            color: #2d3748;
            font-size: 1.8em;
            margin-bottom: 15px;
        }

        .success-message p {
            color: #4a5568;
            margin-bottom: 30px;
        }


        /* ADMIN DATA MODAL STYLES */
        .data-modal-content {
            max-width: 900px;
            padding: 40px;
        }

        .data-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
        }

        .data-header h2 {
            font-size: 2em;
            color: #2d3748;
        }

        .data-actions {
            display: flex;
            gap: 10px;
        }

        .btn-export {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-export:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
        }

        .btn-refresh {
            background: #f7fafc;
            color: #667eea;
            border: 2px solid #667eea;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-refresh:hover {
            background: #667eea;
            color: white;
        }

        #registrationsList {
            max-height: 500px;
            overflow-y: auto;
        }

        .registration-card {
            background: #f7fafc;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .registration-card:hover {
            border-color: #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
        }

        .reg-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .reg-header h4 {
            color: #2d3748;
            font-size: 1.2em;
        }

        .delete-btn {
            background: #fed7d7;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.2em;
            transition: all 0.3s ease;
        }

        .delete-btn:hover {
            background: #fc8181;
            transform: scale(1.1);
        }

        .reg-info p {
            color: #4a5568;
            margin-bottom: 8px;
            line-height: 1.6;
        }

        .reg-info strong {
            color: #2d3748;
        }

        .stats-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            color: white;
        }

        .stats-summary div {
            text-align: center;
        }

        .stats-summary h3 {
            font-size: 2em;
            margin-bottom: 5px;
        }

        .stats-summary p {
            opacity: 0.9;
            font-size: 0.9em;
        }


        .menu-icon {
            position: fixed;
            right: 30px;
            width: 35px;
            height: 28px;
            display: none;
            flex-direction: column;
            justify-content: space-between;
            cursor: pointer;
        }

        .menu-icon span {
            display: block;
            height: 4px;

            background-color: black;
            /* ganti sesuai tema */
            border-radius: 5px;
            transition: 0.3s ease;
        }

        /* Animasi jadi X */
        .menu-icon.active span:nth-child(1) {
            transform: translateY(12px) rotate(45deg);
        }

        .menu-icon.active span:nth-child(2) {
            opacity: 0;
        }

        .menu-icon.active span:nth-child(3) {
            transform: translateY(-12px) rotate(-45deg);
        }


        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {

            .menuBar {
                display: flex;
                flex-direction: column;
                position: fixed;
                top: 0;
                left: 0;
                gap: 15px;
                width: 100vw;
                padding: 50px 20px;
                transform: translateY(-300%);
                background: white;
                z-index: -1;
                transition: all 0.3s ease-in;
            }

            .menuBar.active {

                transform: translateY(50%);
            }

            .menu-icon {
                display: flex;
            }

            /* header {
                padding: 15px 20px;
                flex-wrap: wrap;
            } */

            nav {

                width: 100vw !important;

            }

            .hero {
                flex-direction: column;
                flex-direction: column;
                padding: 100px 20px 40px;
                text-align: center;
            }

            .hero-content h1 {
                font-size: 2.2em;
            }

            .hero-content {
                order: 2;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .hero-image img {
                max-width: 100%;
                margin-top: 40px;
            }

            .about,
            .dashboard,
            .gallery {
                padding: 60px 20px;
            }

            .features-grid,
            .dashboard-grid,
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .section-header h2,
            .dashboard-header h2,
            .gallery-header h2 {
                font-size: 2em;
            }

            .modal-content {
                padding: 30px 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-header h2 {
                font-size: 1.8em;
            }

            .data-modal-content {
                padding: 20px;
            }

            .data-header {
                flex-direction: column;
                gap: 15px;
            }

            .data-actions {
                width: 100%;
                flex-direction: column;
            }

            .btn-export,
            .btn-refresh {
                width: 100%;
            }

            .stats-summary {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">CS</div>
        <div class="menu-icon" id="menuIcon">
            <span></span>
            <span></span>
            <span></span>
        </div>
        <nav class="menuBar">
            {{-- <a href="#about">Tentang Program</a> --}}
            <a href="{{ route('loginClient') }}">Masuk</a>
            <a href="{{ route('registerClient') }}">Daftar Sekerang</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <br>
            <h1>Bakti Anak, Asa untuk Orang Tua</h1>
            <p>Program terapi berbasis STEM yang menghubungkan teknologi, kasih sayang, dan kesehatan keluarga melalui
                pendekatan inovatif dan humanis.</p>
            <div class="hero-buttons">
                <a href="{{ route('registerClient') }}" class="btn btn-primary">Daftar Sekerang</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="{{ asset('staticImages/CARETO.png') }}" alt="Ilustrasi Keluarga Bahagia">
        </div>
    </section>

    <section class="about" id="about">
        <div class="section-header">
            <h2>Tentang Program</h2>
            <p>Care to Share® adalah inovasi berbasis empati yang memadukan terapi saraf, aktivitas keluarga, dan
                teknologi sensorik untuk membangun koneksi sehat antara anak dan orang tua.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card ">
                <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                    <img src="{{ asset('staticImages/healthTracker.png') }}" alt=""
                        style="object-fit: cover; height:100%; width:100%">
                </div>
                <p>Pantau skor kesehatan dan kemajuan kondisi fisik keluarga secara real-time dengan teknologi
                    pemantauan canggih.</p>
            </div>
            <div class="feature-card">
                <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                    <img src="{{ asset('staticImages/gameChallenge.png') }}" alt=""
                        style="object-fit: cover; height:100%; width:100%">
                </div>
                <p>Permainan interaktif yang dirancang khusus untuk menjaga kebugaran dan mempererat hubungan keluarga.
                </p>
            </div>

            <div class="feature-card">
                <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                    <img src="{{ asset('staticImages/smartRemainder.png') }}" alt=""
                        style="object-fit: cover; height:100%; width:100%">
                </div>
                <p>Sistem pengingat otomatis untuk jadwal terapi, aktivitas keluarga, dan refleksi harian.</p>
            </div>

            <div class="feature-card">
                <div style="width:200px; height:200px; overflow:hidden; z-index:10; margin: 10px auto">
                    <img src="{{ asset('staticImages/socialInteraction.png') }}" alt=""
                        style="object-fit: cover; height:100%; width:100%">
                </div>
                <p>Laporan mingguan komprehensif tentang progres kesehatan dan aktivitas keluarga Anda.</p>
            </div>
        </div>
    </section>

    <section class="gallery" id="gallery">
        <div class="section-header">
            <h2>Galeri Aktivitas Keluarga</h2>
            <p>Momen berharga keluarga dalam program Care to Share</p>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="{{ asset('staticImages/terapi.jpg') }}" alt="Aktivitas Terapi">
                <div class="gallery-overlay">
                    <h3>Sesi Terapi Sensorik</h3>
                </div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('staticImages/aktivitas keluarga.jpg') }}" alt="Kegiatan Bersama">
                <div class="gallery-overlay">
                    <h3>Aktivitas Keluarga</h3>
                </div>
            </div>

            <div class="gallery-item">
                <img src="{{ asset('staticImages/games.jpg') }}" alt="Game Challenge">
                <div class="gallery-overlay">
                    <h3>Game Challenge Bersama</h3>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2025 Care to Share — Menghubungkan Sains, Empati, dan Kasih Sayang Keluarga</p>
    </footer>

    <a href="https://wa.me/6285880057519"
        style="display:flex; position:fixed; bottom:30px; right:20px; z-index:10; background-color:rgb(6, 203, 6); border:2px solid white ; border-radius:50px;  text-decoration:none; color:white; gap:10px"
        class="py-3 px-4 ">
        <i class="bi bi-whatsapp"></i>
        <span class="d-none d-lg-flex">Hubungi Kami</span>
    </a>

    <script>
        const menuIcon = document.getElementById("menuIcon");
        const menuBar = document.querySelector(".menuBar");
        menuIcon.addEventListener("click", () => {
            menuIcon.classList.toggle("active");
            menuBar.classList.toggle("active");
        });
    </script>
</body>

</html>
