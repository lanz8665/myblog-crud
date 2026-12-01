<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MyBlog - Beranda</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="assets/font-awesome/css/all.min.css">
</head>

<body>

    <!-- Header -->
    <header class="header">
        <div class="navbar container">

            <a href="index.php" class="logo">
                <i class="fas fa-book-open"></i>
                My<span>Blog.</span>
            </a>

            <ul class="menu">
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="#">Tentang</a></li>
                <li><a href="#">Artikel</a></li>
                <li><a href="#">Produk</a></li>
                <li><a href="#">Layanan</a></li>
                <li><a href="#">Kontak</a></li>
                <li>
                    <a href="admin/login.php" class="btn-login">
                        <i class="fas fa-user-lock"></i> Login
                    </a>
                </li>
            </ul>

        </div>
    </header>

    <div class="container">

        <!-- Hero -->
        <section class="hero">

            <h1>Selamat Datang di MyBlog</h1>

            <p>
                Blog pribadi seputar teknologi, pendidikan,
                pemrograman, dan berbagai informasi lainnya.
            </p>

            <a href="#content" class="btn-hero">
                Baca Artikel <i class="fas fa-arrow-right"></i>
            </a>

        </section>

        <!-- Content -->
        <div class="content" id="content">

            <!-- Main Content -->
            <main class="main">

                <span class="kategori">BERANDA</span>

                <h2 class="judul">Halaman Beranda</h2>

                <div class="penulis">
                    <span>
                        <i class="far fa-user"></i>
                        Lalan Jaelani
                    </span>

                    <span>
                        <i class="far fa-calendar-alt"></i>
                        05 Mei 2025
                    </span>
                </div>

                <hr>

                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing
                    elit. Reiciendis, magnam. Libero quod voluptates
                    voluptas eum porro a, perspiciatis placeat animi.
                    Sapiente magni neque iure dolores, temporibus
                    doloribus! Minima, ab porro!
                </p>

                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing
                    elit. Earum nesciunt quisquam beatae exercitationem
                    facilis aliquam, saepe, eos harum perferendis tenetur
                    placeat molestias debitis explicabo eveniet?
                    Nulla quisquam saepe eius obcaecati ratione odit
                    architecto!
                </p>

                <p>
                    Lorem ipsum dolor, sit amet consectetur adipisicing
                    elit. Iusto nostrum unde voluptatum odio aliquam,
                    omnis inventore beatae. Ab, illo. Rerum eos maxime
                    quasi. Explicabo molestias vitae recusandae id
                    consequatur consequuntur suscipit exercitationem.
                </p>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Magni ea recusandae iure soluta
                    reprehenderit, qui eligendi possimus dicta aliquam reiciendis debitis velit sunt voluptatem. Magni
                    earum quaerat unde consequatur iste!
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Velit sunt consectetur omnis ex sapiente
                    maiores quod, odio eos quo, esse aliquid, nemo accusantium rem alias similique tempore vel nostrum
                    totam!
                </p>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Asperiores eaque totam repellat saepe nulla
                    explicabo voluptatum. Vel, eligendi. In repellat asperiores id tempora temporibus doloribus minus
                    consectetur accusamus explicabo praesentium.
                    Ipsa, est ducimus consequuntur, quia aliquam culpa tempore impedit rerum nihil maiores similique
                    dignissimos aspernatur officiis id quis minima nemo tempora amet asperiores veritatis fuga iure
                    iusto. Quaerat, numquam quae.
                </p>

            </main>

            <!-- Sidebar -->
            <aside class="sidebar">

                <div class="sidebar-card">

                    <h3>Tentang MyBlog</h3>

                    <img src="img/myblog1.png" alt="Foto artikel">

                    <p>
                        MyBlog merupakan media berbagi informasi,
                        artikel, pengetahuan, dan inspirasi yang
                        bermanfaat bagi para pembaca.
                    </p>

                    <a href="#" class="read-more">
                        Selengkapnya
                        <i class="fas fa-arrow-right"></i>
                    </a>

                </div>

                <div class="sidebar-card">

                    <h3>Kategori</h3>

                    <ul class="kategori-list">
                        <li>
                            <a href="#">
                                <i class="fas fa-laptop-code"></i>
                                Teknologi
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-graduation-cap"></i>
                                Pendidikan
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-code"></i>
                                Pemrograman
                            </a>
                        </li>
                        <li>
                            <a href="#">
                                <i class="fas fa-book"></i>
                                Artikel Umum
                            </a>
                        </li>
                    </ul>

                </div>

            </aside>

        </div>

    </div>

    <!-- Footer -->
    <footer class="footer">

        <h3>My<span>Blog.</span></h3>

        <p>Berbagi Pengetahuan dan Inspirasi.</p>

        <div class="social-media">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-youtube"></i></a>
            <a href="#"><i class="fab fa-github"></i></a>
        </div>

        <div class="copyright">
            &copy; <?= date('Y'); ?> MyBlog. All Rights Reserved.
        </div>

    </footer>

</body>

</html>