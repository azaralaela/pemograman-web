<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Desain</title>
    <style>
       
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { 
            background-color: #1a1a1a; 
            color: white; 
            font-family: sans-serif; 
            padding-top: 64px; 
        }

        nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 64px;
            background-color: rgba(26, 26, 26, 0.85);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 50;
        }
        .nav-container {
            width: 100%;
            max-width: 1024px;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .nav-logo {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .nav-menu {
            display: flex;
            gap: 32px;
        }
        .nav-menu a {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }
        .text-white { color: #ffffff; }
        .text-gray { color: #a3a3a3; }
        .nav-menu a:hover { color: #ffffff; }

        
        section {
            min-height: screen;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .h-screen { height: 100vh; }
        .max-w-5xl { width: 100%; max-width: 1024px; }

        
        .bg-gradient-custom {
            background: linear-gradient(135deg, #2d2d2d 0%, #121212 100%);
            height: 500px;
            display: flex;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%;
        }
        .hero-left {
            width: 50%;
            padding: 64px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .hero-left h1 {
            font-size: 60px;
            font-weight: bold;
            line-height: 1.1;
            text-transform: uppercase;
            letter-spacing: -2px;
        }
        .hero-profile-box {
            margin-top: 24px;
            border-left: 4px solid white;
            padding-left: 16px;
        }
        .hero-profile-box .name { font-size: 18px; font-weight: 600; }
        .hero-profile-box .role { color: #a3a3a3; margin-top: 4px; }
        .hero-right {
            width: 50%;
            background-size: cover;
            background-position: center;
        }

        
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            width: 100%;
        }
        .grid-3 h2 { font-size: 30px; font-weight: bold; text-transform: uppercase; margin-bottom: 16px; }
        .text-relaxed { color: #a3a3a3; line-height: 1.625; }
        
        .profile-img-container {
            background-color: #d4d4d4;
            width: 256px;
            height: 320px;
            border-radius: 2px;
            overflow: hidden;
            margin: 0 auto;
        }
        .profile-img-container img { width: 100%; height: 100%; object-fit: cover; }
        
        .border-b-gray { border-bottom: 1px solid #525252; padding-bottom: 8px; }
        .space-y-4 li { list-style: none; margin-bottom: 16px; font-size: 14px; color: #d4d4d4; }

        
        .portfolio-section {
            background-color: #121212;
            flex-direction: column;
            padding: 80px 40px;
        }
        .portfolio-section h2 { font-size: 24px; font-weight: bold; margin-bottom: 48px; text-transform: uppercase; letter-spacing: 4px; }
        .card { height: 384px; border-radius: 4px; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3); transition: transform 0.3s; }
        .card:hover { transform: scale(1.05); }
        .bg-white { background-color: white; }
        .bg-orange { background-color: #fed7aa; }
        .bg-blue { background-color: #dbeafe; }

        
        .text-center { text-center: center; display: block; width: 100%; text-align: center; }
        .text-center h2 { font-size: 48px; font-weight: bold; margin-bottom: 16px; text-transform: uppercase; }
        .text-xl { font-size: 20px; color: #a3a3a3; letter-spacing: 2px; margin-bottom: 40px; }
        .contact-box { display: inline-block; text-align: left; }
        .contact-box p { margin-bottom: 8px; }
    </style>
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="nav-logo">azaralla</div>
            <div class="nav-menu">
                <a href="#home" class="text-white">Home</a>
                <a href="#about" class="text-gray">About</a>
                <a href="#portfolio" class="text-gray">Portfolio</a>
                <a href="#contact" class="text-gray">Contact</a>
            </div>
        </div>
    </nav>

    <section id="home" class="h-screen">
        <div class="max-w-5xl">
            <div class="bg-gradient-custom">
                <div class="hero-left">
                    <h1>Desain<br>Portfolio</h1>
                    <div class="hero-profile-box">
                        <p class="name">AZARA LAELASARI</p>
                        <p class="role">Desain Grafis</p>
                    </div>
                </div>
                <div class="hero-right" style="background-image: url('https://via.placeholder.com/600x800');"></div>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="max-w-5xl grid-3">
            <div>
                <h2>Tentang Saya</h2>
                <p class="text-relaxed">Halo! Perkenalkan nama saya Azara Laelasari, mahasiswi Program Studi Teknik Informatika</p>
            </div>
            <div>
                <div class="profile-img-container">
                    <img src="azara.jpeg.jpeg" alt="Foto Profil">
                </div>
            </div>
            <div>
                <h2 style="font-size: 20px;" class="border-b-gray">Pengalaman</h2>
                <ul class="space-y-4">
                    <li><strong>Ruang Edit:</strong> Kelas Editing Online (2023 - Sekarang)</li>
                    <li><strong>Warga Ngedit:</strong> Komunitas Desain (2023 - Sekarang)</li>
                </ul>
            </div>
        </div>
    </section>

    <section id="portfolio" class="portfolio-section">
        <h2>Hasil Karya</h2>
        <div class="max-w-5xl gallery-grid">
            <div class="card bg-white"></div>
            <div class="card bg-orange"></div>
            <div class="card bg-blue"></div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="contact-center">
            <h2>Terima Kasih</h2>
            <p class="contact-sub">LET'S WORK TOGETHER</p>
            
            <div class="contact-box-wrapper">
                <div class="contact-box">
                    <a href=" https://www.whatsapp.com/business/" target="_blank" class="contact-item">
                        <i class="fa-brands fa-whatsapp"></i>
                        <span>(+62) 856 4098 7258</span>
                    </a>
                    
                    <a href="mailto:azaralaelasari@gmail.com" class="contact-item">
                        <i class="fa-regular fa-envelope"></i>
                        <span>azaralaelasari@gmail.com</span>
                    </a>
                    
                    <a href="https://www.instagram.com/azaralla._?igsh=aXB6YnJ6cTd0M2x0" target="_blank" class="contact-item">
                        <i class="fa-brands fa-instagram-in"></i>
                        <span>Instagram : azaralla._</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

</body>
</html>