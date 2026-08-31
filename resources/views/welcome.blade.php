<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Portofolio Sultan Banyu Nabontar</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            color: #333;
        }

        /* Navbar */
        nav {
            background-color: #1e293b;
            color: white;
            padding: 18px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            font-size: 24px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
        }

        nav ul li a:hover {
            color: #38bdf8;
        }

        /* Hero */
        .hero {
            min-height: 500px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 30px;
            background-color: white;
        }

        .hero h1 {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .hero h1 span {
            color: #2563eb;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 25px;
            color: #666;
        }

        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: white;
            padding: 12px 25px;
            border-radius: 6px;
            text-decoration: none;
        }

        .btn:hover {
            background-color: #1d4ed8;
        }

        /* Section */
        section {
            padding: 70px 10%;
            text-align: center;
        }

        section h2 {
            font-size: 30px;
            margin-bottom: 20px;
        }

        .about {
            background-color: #eaf0f8;
        }

        /* Biodata */
        .biodata {
            background: white;
            max-width: 500px;
            margin: 30px auto;
            padding: 25px;
            border-radius: 10px;
            text-align: left;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .biodata p {
            margin: 12px 0;
        }

        /* Skills */
        .skills {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .skill {
            background-color: white;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            font-weight: bold;
        }

        /* Project */
        .projects {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .project {
            background-color: white;
            width: 280px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .project h3 {
            margin-bottom: 15px;
            color: #2563eb;
        }

        /* Contact */
        .contact {
            background-color: #eaf0f8;
        }

        /* Footer */
        footer {
            background-color: #1e293b;
            color: white;
            text-align: center;
            padding: 20px;
        }

        /* Responsive HP */
        @media (max-width: 600px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }

            nav ul {
                gap: 12px;
                font-size: 14px;
            }

            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav>
        <h2>Portofolio</h2>

        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#skill">Skill</a></li>
            <li><a href="#project">Project</a></li>
        </ul>
    </nav>


    <!-- Home -->
    <div class="hero" id="home">
        <div>
            <h1>Halo, Saya <span>Sultan Banyu Nabontar</span></h1>

            <p>Siswa Kelas XI RPL</p>

            <a href="#tentang" class="btn">Tentang Saya</a>
        </div>
    </div>


    <!-- Tentang -->
    <section class="about" id="tentang">

        <h2>Tentang Saya</h2>

        <p>
            Saya adalah seorang siswa kelas XI RPL yang tertarik
            dengan dunia teknologi dan pemrograman.
        </p>

        <div class="biodata">
            <p><b>Nama:</b> Sultan Banyu Nabontar</p>
            <p><b>Kelas:</b> XI RPL</p>
            <p><b>Jurusan:</b> Rekayasa Perangkat Lunak</p>
            <p><b>Minat:</b> Programming dan Web Development</p>
        </div>

    </section>


    <!-- Skill -->
    <section id="skill">

        <h2>Keahlian Saya</h2>

        <div class="skills">
            <div class="skill">HTML</div>
            <div class="skill">CSS</div>
            <div class="skill">JavaScript</div>
            <div class="skill">Laravel</div>
        </div>

    </section>


    <!-- Project -->
    <section class="about" id="project">

        <h2>Project Saya</h2>

        <div class="projects">

            <div class="project">
                <h3>Website Portofolio</h3>

                <p>
                    Website pribadi untuk menampilkan informasi
                    tentang diri dan keahlian saya.
                </p>
            </div>


            <div class="project">
                <h3>Aplikasi Kasir</h3>

                <p>
                    Aplikasi sederhana untuk menghitung total
                    pembayaran dan kembalian.
                </p>
            </div>


            <div class="project">
                <h3>Sistem Hotel</h3>

                <p>
                    Sistem informasi untuk membantu proses
                    reservasi dan pengelolaan hotel.
                </p>
            </div>

        </div>

    </section>


    <!-- Contact -->
    <section class="contact">

        <h2>Kontak</h2>

        <p>Terima kasih sudah mengunjungi website portofolio saya.</p>

    </section>


    <!-- Footer -->
    <footer>
        <p>© 2026 Sultan Banyu Nabontar | XI RPL</p>
    </footer>

</body>
</html>