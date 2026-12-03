
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TicketIn - Event Ticketing</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
</head>

<body>

    <!-- ================= NAVBAR ================= -->
    <nav class="navbar">

        <div class="logo">TicketIn.</div>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#concerts">Concerts</a>
        </div>

        <div class="nav-actions">
            <a href="<?= base_url('login') ?>" class="login">Login</a>
            <a href="<?= base_url('register') ?>" class="register">Register</a>
        </div>

    </nav>


    <!-- ================= HERO SECTION ================= -->
    <section class="hero" id="home">

        <div class="hero-content">

            <span class="hero-tag">
                ✨ YOUR EVENT, YOUR EXPERIENCE
            </span>

            <h1>
                Discover Events.
                <span>Get Your Tickets.</span>
            </h1>

            <p>
                Temukan berbagai konser musik, festival, dan event
                menarik lainnya. Jelajahi acara favoritmu dan pesan
                tiket dengan mudah melalui TicketIn.
            </p>

            <div class="hero-buttons">

                <a href="#concerts" class="btn-primary">
                    🎟 Explore Events
                </a>

                <a href="#about" class="btn-secondary">
                    Learn More
                </a>

            </div>

            <div class="hero-stats">

                <div>
                    <strong>100+</strong>
                    <span>Events</span>
                </div>

                <div>
                    <strong>50+</strong>
                    <span>Artists</span>
                </div>

                <div>
                    <strong>Easy</strong>
                    <span>Booking</span>
                </div>

            </div>

        </div>


        <!-- Hero Image -->
        <div class="hero-visual">

            <div class="hero-image-main">

                <img
                    src="<?= base_url('assets/image/konser.jfif') ?>"
                    alt="Featured Concert"
                >

            </div>

            <div class="floating-card card-top">
                🎵 Live Music Experience
            </div>

            <div class="floating-card card-bottom">
                🎟 Your Ticket, Your Experience!
            </div>

        </div>

    </section>


    <!-- ================= SEARCH EVENT ================= -->
    <section class="search-event">

        <div class="search-box">

            <span class="search-icon">🔍</span>

            <input
                type="text"
                placeholder="Cari konser, artis, atau event favoritmu..."
            >

            <button type="button">Search</button>

        </div>

    </section>


    <!-- ================= EVENT CATEGORIES ================= -->
    <section class="categories">

        <h2>Explore Categories</h2>

        <p>Temukan event sesuai minatmu</p>

        <div class="category-list">

            <a href="#concerts" class="category-item">
                🎵 <span>Music</span>
            </a>

            <a href="#concerts" class="category-item">
                🎤 <span>Concert</span>
            </a>

            <a href="#concerts" class="category-item">
                🎉 <span>Festival</span>
            </a>

            <a href="#concerts" class="category-item">
                ⚽ <span>Sports</span>
            </a>

            <a href="#concerts" class="category-item">
                🎭 <span>Arts</span>
            </a>

        </div>

    </section>


    <!-- ================= ABOUT SECTION ================= -->
    <section class="about" id="about">

        <div class="about-content">

            <span class="about-label">ABOUT US</span>

            <h2>Discover Music, Create Memories with TicketIn</h2>

            <p>
                TicketIn merupakan platform pemesanan tiket acara yang
                dirancang untuk memberikan pengalaman yang mudah dan
                praktis bagi para pecinta musik dalam menemukan berbagai
                konser dan acara favorit mereka.
            </p>

            <p>
                Melalui TicketIn, pengguna dapat menjelajahi berbagai
                pilihan konser, melihat informasi acara, mengetahui
                harga tiket, serta melakukan pemesanan tiket melalui
                satu platform.
            </p>

            <p>
                Kami hadir untuk menghubungkan para penggemar dengan
                pengalaman musik yang mereka sukai. Dengan proses
                pemesanan yang sederhana dan informasi acara yang
                mudah diakses, TicketIn membantu pengguna merencanakan
                momen spesial mereka bersama musisi dan acara favorit.
            </p>

            <p>
                Temukan konser favoritmu, pesan tiketmu, dan nikmati
                pengalaman musik yang tidak terlupakan bersama TicketIn!
            </p>

        </div>

    </section>


    <!-- ================= POPULAR CONCERTS ================= -->
    <section class="concerts" id="concerts">

        <div class="concert-header">

            <div>
                <span class="section-tag">DON'T MISS OUT</span>

                <h2>Popular Concerts 🔥</h2>

                <p>
                    Find and enjoy your favorite concerts!
                </p>
            </div>

            <a href="#concerts" class="view-all">
                View All Events →
            </a>

        </div>


        <div class="concert-container">


            <!-- CONCERT 1 -->
            <div class="concert-card">

                <div class="concert-image">

                    <img
                        src="<?= base_url('assets/image/enhy.jfif') ?>"
                        alt="Blood Saga"
                    >

                    <span class="event-badge">
                        🔥 Popular
                    </span>

                </div>

                <div class="concert-info">

                    <span class="event-category">MUSIC</span>

                    <h3>Blood Saga</h3>

                    <p>📅 December 2026</p>

                    <p>📍 Jakarta</p>

                    <div class="event-price">

                        <div>
                            <small>Starting from</small>
                            <strong>Rp2.750.000</strong>
                        </div>

                        <a href="<?= base_url('login') ?>" class="btn-book">
                            Book Ticket
                        </a>

                    </div>

                </div>

            </div>


            <!-- CONCERT 2 -->
            <div class="concert-card">

                <div class="concert-image">

                    <img
                        src="<?= base_url('assets/image/17.jfif') ?>"
                        alt="Be The Sun"
                    >

                    <span class="event-badge">
                        ⭐ Trending
                    </span>

                </div>

                <div class="concert-info">

                    <span class="event-category">MUSIC</span>

                    <h3>Be The Sun</h3>

                    <p>📅 December 2026</p>

                    <p>📍 Surabaya</p>

                    <div class="event-price">

                        <div>
                            <small>Starting from</small>
                            <strong>Rp2.500.000</strong>
                        </div>

                        <a href="<?= base_url('login') ?>" class="btn-book">
                            Book Ticket
                        </a>

                    </div>

                </div>

            </div>


            <!-- CONCERT 3 -->
            <div class="concert-card">

                <div class="concert-image">

                    <img
                        src="<?= base_url('assets/image/cor.jfif') ?>"
                        alt="Put Your Phone Down"
                    >

                    <span class="event-badge">
                        ✨ Featured
                    </span>

                </div>

                <div class="concert-info">

                    <span class="event-category">MUSIC</span>

                    <h3>Put Your Phone Down</h3>

                    <p>📅 January 2027</p>

                    <p>📍 Bandung</p>

                    <div class="event-price">

                        <div>
                            <small>Starting from</small>
                            <strong>Rp2.000.000</strong>
                        </div>

                        <a href="<?= base_url('login') ?>" class="btn-book">
                            Book Ticket
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>


    <!-- ================= FOOTER ================= -->
    <footer>

        <div class="footer-content">

            <h2>TicketIn.</h2>

            <p>
                Find your favorite events and create unforgettable memories.
            </p>

            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#concerts">Concerts</a>
            </div>

            <div class="footer-bottom">
                &copy; 2026 TicketIn. All Rights Reserved.
            </div>

        </div>

    </footer>

</body>
</html>
