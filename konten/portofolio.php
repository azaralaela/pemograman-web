<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Azara Laelasari</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
        }

        html {
            scroll-behavior: smooth; 
        }

        body {
            background-color: #f0f0f0;
            overflow-x: hidden;
        }

       
        .slide {
            position: relative;
            width: 100vw;
            min-height: 100vh;
            background-color: #dca2a8; 
            display: flex;
            overflow: hidden;
            padding-bottom: 10vh;
        }

        .slide::before {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            width: 25%;
            height: 100%;
            background-color: #d4939a; 
            z-index: 1;
        }

        .deco {
            position: absolute;
            opacity: 0.35;
            pointer-events: none;
            z-index: 2;
            user-select: none;
        }

        .header-nav {
            position: fixed;
            top: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4vh 5vw;
            z-index: 100;
        }

        .logo-nav {
            color: #ffffff;
            font-weight: 800;
            font-size: 1.5rem;
            line-height: 1.1;
            text-decoration: none;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2.5vw;
        }

        nav ul li a {
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-decoration: none;
            opacity: 0.8;
            transition: 0.3s;
        }

        nav ul li a:hover {
            opacity: 1;
            border-bottom: 2px solid #ffffff;
            padding-bottom: 5px;
        }

        /* SLIDE 1 */
        #slide-1 .cover-left { flex: 1.2; display: flex; flex-direction: column; justify-content: center; padding-left: 8vw; padding-top: 15vh; color: #ffffff; z-index: 2; }
        .tag-creative { font-size: 2.5rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; }
        .title-portfolio { font-size: 5.5rem; font-weight: 900; line-height: 1; margin-bottom: 4vh; text-shadow: 2px 4px 15px rgba(0, 0, 0, 0.15); }
        .name-badge { font-size: 1.5rem; font-weight: 700; border-bottom: 3px solid #ffffff; display: inline-block; padding-bottom: 4px; margin-bottom: 1.5vh; }
        .sub-role { display: flex; align-items: center; font-size: 1.2rem; font-weight: 400; opacity: 0.9; }
        .sub-role::before { content: ''; width: 12px; height: 12px; background-color: #ffffff; margin-right: 12px; }
        .cover-right { flex: 1; display: flex; align-items: flex-end; z-index: 2; justify-content: center; padding-top: 10vh; }
        .profile-png { height: 85vh; width: auto; object-fit: contain; filter: drop-shadow(5px 10px 20px rgba(0,0,0,0.2)); }

        #slide-1 .f1 { top: 12vh; right: 32vw; font-size: 3.5rem; }
        #slide-1 .b1 { top: 15vh; right: 5vw; font-size: 5rem; }
        #slide-1 .f2 { bottom: 5vh; left: 2vw; font-size: 2.5rem; }

        /* SLIDE 2 */
        .about-content { flex: 1; display: flex; padding: 20vh 8vw 5vh 8vw; align-items: center; z-index: 2; }
        .about-text { flex: 1.3; color: #ffffff; }
        .hello-badge { font-size: 4.5rem; font-weight: 900; line-height: 1; }
        .welcome-text { font-size: 1.8rem; font-weight: 700; margin-bottom: 4vh; opacity: 0.9; }
        .description { font-size: 1.2rem; line-height: 1.7; }
        .about-image { flex: 1; display: flex; justify-content: center; }
        .profile-frame { width: 300px; height: 400px; border: 8px solid #ffffff; border-radius: 10px; overflow: hidden; transform: rotate(2deg); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
        .profile-frame img { width: 100%; height: 100%; object-fit: cover; }

        #slide-2 .f1 { bottom: 10vh; left: 5vw; font-size: 4rem; }
        #slide-2 .b1 { top: 25vh; right: 5vw; font-size: 4rem; transform: rotate(-20deg); }

        /* SLIDE 3 */
        .skills-content { flex: 1; display: flex; padding: 20vh 8vw 5vh 8vw; z-index: 2; color: #ffffff; }
        .skills-left { flex: 1; padding-right: 5vw; border-right: 2px solid rgba(255, 255, 255, 0.5); }
        .skills-left h1 { font-size: 3.5rem; font-weight: 900; margin-bottom: 5vh; line-height: 1; }
        .skill-group { margin-bottom: 4vh; }
        .skill-group h3 { font-size: 1.5rem; font-weight: 800; text-transform: uppercase; margin-bottom: 1.5vh; }
        .skill-group p { font-size: 1.1rem; line-height: 1.6; opacity: 0.95; }
        .skill-group ul { list-style: none; }
        .skill-group ul li::before { content: '•'; font-weight: bold; margin-right: 10px; }
        .skills-right { flex: 1; padding-left: 5vw; }
        .skills-right h1 { font-size: 3.5rem; font-weight: 900; margin-bottom: 5vh; }
        .tools-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; max-width: 380px; }
        .tool-icon { width: 90px; height: 90px; background: #fff; border-radius: 15px; display: flex; justify-content: center; align-items: center; box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .tool-icon img { width: 65%; height: 65%; object-fit: contain; }

        #slide-3 .f1 { bottom: 5vh; left: 10vw; font-size: 5rem; }
        #slide-3 .f2 { bottom: 15vh; right: 5vw; font-size: 3.5rem; }
        #slide-3 .b1 { top: 15vh; right: 28vw; font-size: 4rem; transform: rotate(15deg); }

        /* SLIDE 4 */
        .contact-content { flex: 1; display: flex; padding: 22vh 8vw 5vh 8vw; z-index: 2; color: #ffffff; }
        .contact-left { flex: 1.2; }
        .contact-left h1 { font-size: 4rem; font-weight: 900; line-height: 1.1; margin-bottom: 6vh; text-transform: uppercase; }
        .contact-list { display: flex; flex-direction: column; gap: 4vh; }
        .contact-item { display: flex; align-items: center; text-decoration: none; color: #ffffff; transition: 0.3s; }
        .contact-item:hover { transform: translateX(10px); opacity: 0.8; }
        .contact-icon { width: 90px; height: 90px; background: #fff; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin-right: 20px; font-size: 1.8rem; box-shadow: 0 8px 15px rgba(0,0,0,0.1); }
        .fa-instagram { color: #E1306C; }
        .fa-tiktok { color: #000000; }
        .fa-envelope { color: #4285F4; }
        .contact-text h3 { font-size: 1.4rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        .contact-text p { font-size: 1.1rem; opacity: 0.9; }
        .contact-right { flex: 1; display: flex; justify-content: center; align-items: center; }
        .contact-photo-frame { width: 350px; height: 450px; border: 10px solid #ffffff; border-radius: 15px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
        .contact-photo-frame img { width: 100%; height: 100%; object-fit: cover; }

        #slide-4 .f1 { top: 10vh; right: 35vw; font-size: 5rem; }
        #slide-4 .f2 { bottom: 5vh; left: 10vw; font-size: 4rem; }
        #slide-4 .b1 { top: 15vh; left: 45vw; font-size: 4rem; transform: rotate(25deg); }
    </style>
</head>
<body>

    <header class="header-nav">
        <a href="#slide-1" class="logo-nav">ZA<br>AA</a>
        <nav>
            <ul> 
                <li><a href="#slide-1">Home</a></li>
                <li><a href="#slide-2">About Me</a></li>
                <li><a href="#slide-3">Skills & Tools</a></li>
                <li><a href="#slide-4">Contact Person</a></li>
            </ul>
        </nav>
    </header>

    <section class="slide" id="slide-1">
        <div class="deco f1">🌸</div>
        <div class="deco b1">🦋</div>
        <div class="deco f2">🌸</div>

        <div class="cover-left">
            <h1 class="title-portfolio">Portofolio</h1>
            <div style="width:120px; height:2px; background:#fff; margin-bottom:3vh;"></div>
            <p class="name-badge">Azara Laelasari</p>
        </div>
        <div class="cover-right">
        </div>
    </section>

    <section class="slide" id="slide-2">
        <div class="deco f1">🌸</div>
        <div class="deco b1">🦋</div>

        <main class="about-content">
            <div class="about-text">
                <h1 class="hello-badge">HELLO!</h1>
                <h2 class="welcome-text">WELCOME TO MY PORTOFOLIO</h2>
                <div class="description">
                    <p>My name is <b>Azara Laelasari</b> or also known as Zara.</p>
                    <p>A student of Informatics Engineering Major at Universitas Science Al-Qur'an.</p>
                    <p>I'm an Informatics Engineering student with a passion for digital media and technology. I enjoy learning web development and exploring various creative digital tools.</p>
                </div>
            </div>
            <div class="about-image"><div class="profile-frame"><img src="azara.jpeg.jpeg" alt="About Me"></div></div>
        </main>
    </section>

    <section class="slide" id="slide-3">
        <div class="deco f1">🌸</div>
        <div class="deco f2">🌸</div>
        <div class="deco b1">🦋</div>

        <main class="skills-content">
            <div class="skills-left">
                <h1>PERSONAL<br>SKILLS</h1>
                <div class="skill-group"><h3>Soft Skills</h3><p>Continous Learning | Problem Solving | Time Management | Adabtability</p></div>
                
            </div>
            <div class="skills-right">
                <h1>TOOLS</h1>
                <div class="tools-grid">
                    <div class="tool-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/9a/Visual_Studio_Code_1.35_icon.svg/960px-Visual_Studio_Code_1.35_icon.svg.png?utm_source=id.wikipedia.org&utm_campaign=index&utm_content=thumbnail" alt="Visual Studio Code"></div>
                    <div class="tool-icon"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSPtP7I_08P4ZcjKNZYWBxHJtuGnwE_CIbgGw&s" alt="XAMPP"></div>
                    <div class="tool-icon"><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/e/e1/Google_Chrome_icon_%28February_2022%29.svg/250px-Google_Chrome_icon_%28February_2022%29.svg.png" alt="Web Browser"></div>
                    <div class="tool-icon"><img src="https://static.vecteezy.com/system/resources/previews/056/850/847/non_2x/canva-app-logo-on-a-transparent-background-free-png.png" alt="Canva"></div>
                </div>
            </div>
        </main>
    </section>

    <section class="slide" id="slide-4">
        <div class="deco f1">🌸</div>
        <div class="deco f2">🌸</div>
        <div class="deco b1">🦋</div>

        <main class="contact-content">
            <div class="contact-left">
                <h1>KEEP IN TOUCH<br>WITH ME !</h1>
                <div class="contact-list">
                    <a href="https://www.instagram.com/azaralla._?igsh=aXB6YnJ6cTd0M2x0" target="_blank" class="contact-item">
                        <div class="contact-icon"><img src="https://png.pngtree.com/element_our/sm/20180630/sm_5b37de3263964.jpg" style="width:60%; height:60%; object-fit:contain;"></div>
                        <div class="contact-text"><h3>Instagram</h3><p>@azaralla._</p></div>
                    </a>
                    <a href="https://www.tiktok.com/@girlll.co?_r=1&_t=ZS-96TzLc7rFfU" target="_blank" class="contact-item">
                        <div class="contact-icon"><img src="https://img.magnific.com/premium-vector/social-media-icon-illustration-tiktok-tiktok-icon-vector-illustration_561158-2136.jpg?semt=ais_hybrid&w=740&q=80" style="width:60%; height:60%; object-fit:contain;"></div>
                        <div class="contact-text"><h3>Tiktok</h3><p>@jayaaa</p></div>
                    </a>
                    <a href="mailto:azaralaelasari@gmail.com" class="contact-item">
                        <div class="contact-icon"><img src="https://thumbs.dreamstime.com/b/%D0%BF%D0%B5%D1%87%D0%B0%D1%82%D1%8C-201003176.jpg" style="width:60%; height:60%; object-fit:contain;"></div>
                        <div class="contact-text"><h3>E-mail</h3><p>azaralaelasari@gmail.com</p></div>
                    </a>
                </div>
            </div>
            <div class="contact-right"><div class="contact-photo-frame"><img src="zara.jpeg" alt="Contact Photo"></div></div>
        </main>
    </section>

</body>
</html>