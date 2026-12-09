<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Nsubuga Abdallah - Laravel and PHP Developer in Kampala, Uganda. Web applications, e-commerce and database systems.">
    <title>Nsubuga Abdallah | Laravel & PHP Developer</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #081426;
            --navy-light: #10233d;
            --gold: #d9ad55;
            --gold-light: #f0ce83;
            --white: #f8fafc;
            --muted: #aab7c9;
            --line: rgba(255,255,255,.10);
            --surface: #0d1c30;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; scroll-behavior: smooth; }

        body {
            background: var(--navy);
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            line-height: 1.7;
        }

        a { color: inherit; text-decoration: none; }
        .container { width: min(1140px, 90%); margin: auto; }

        header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(8,20,38,.94);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--line);
        }

        .navbar {
            min-height: 78px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .brand {
            font-family: 'Outfit', sans-serif;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand span { color: var(--gold); }

        nav { display: flex; align-items: center; gap: 28px; }
        nav a { color: var(--muted); font-size: 13px; font-weight: 600; transition: .25s; }
        nav a:hover { color: var(--gold); }

        .nav-contact {
            border: 1px solid var(--gold);
            color: var(--gold);
            padding: 9px 17px;
            border-radius: 5px;
        }

        .hero {
            min-height: 690px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 82% 35%, rgba(217,173,85,.12), transparent 35%),
                linear-gradient(120deg, #081426 45%, #10233d 100%);
        }

        .hero::after {
            content: "</>";
            position: absolute;
            right: 7%;
            top: 17%;
            font-family: 'Outfit', sans-serif;
            font-size: clamp(150px, 24vw, 330px);
            font-weight: 800;
            color: rgba(217,173,85,.045);
            pointer-events: none;
        }

        .hero-content { position: relative; z-index: 1; max-width: 760px; padding: 100px 0; }

        .eyebrow {
            color: var(--gold);
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        h1 {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(44px, 7vw, 78px);
            line-height: 1.08;
            letter-spacing: -2px;
            margin-bottom: 18px;
        }

        h1 span { color: var(--gold); }

        .hero h2 {
            color: #dbe4f0;
            font-size: clamp(17px, 2.4vw, 23px);
            font-weight: 500;
            margin-bottom: 20px;
        }

        .hero-description { max-width: 610px; color: var(--muted); font-size: 16px; }

        .hero-actions { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 34px; }

        .button {
            display: inline-block;
            padding: 13px 23px;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 700;
            transition: .25s;
        }

        .button-gold { background: var(--gold); color: var(--navy); }
        .button-gold:hover { background: var(--gold-light); transform: translateY(-3px); }
        .button-outline { border: 1px solid rgba(255,255,255,.3); color: white; }
        .button-outline:hover { border-color: var(--gold); color: var(--gold); }

        .location { color: var(--muted); font-size: 13px; margin-top: 34px; }
        .location span { color: var(--gold); }

        section { padding: 100px 0; }
        .section-heading { margin-bottom: 45px; }
        .section-label { color: var(--gold); text-transform: uppercase; letter-spacing: 3px; font-size: 11px; font-weight: 800; }
        .section-heading h2 { font-family: 'Outfit', sans-serif; font-size: clamp(30px, 4vw, 43px); margin-top: 9px; }
        .section-heading p { color: var(--muted); max-width: 650px; margin-top: 12px; }

        .about-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 65px; align-items: center; }
        .about-copy p { color: var(--muted); margin-bottom: 18px; }
        .about-highlight {
            border-left: 3px solid var(--gold);
            background: var(--surface);
            padding: 25px;
            color: #dbe4f0;
            border-radius: 0 7px 7px 0;
        }

        .focus-card {
            background: linear-gradient(145deg, #122640, #0c192b);
            border: 1px solid var(--line);
            padding: 35px;
            border-radius: 10px;
        }

        .focus-card .big-mark { color: var(--gold); font-family: 'Outfit'; font-size: 65px; font-weight: 800; line-height: 1; }
        .focus-card h3 { font-family: 'Outfit'; font-size: 23px; margin: 17px 0 10px; }
        .focus-card p { color: var(--muted); font-size: 14px; }

        .skills-section, .projects-section { background: #0b192b; }

        .skills-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .skill-card, .project-card, .service-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 25px;
            transition: .25s;
        }

        .skill-card:hover, .project-card:hover, .service-card:hover {
            transform: translateY(-5px);
            border-color: rgba(217,173,85,.55);
        }

        .skill-card h3, .service-card h3 { font-family: 'Outfit'; font-size: 18px; margin-bottom: 8px; }
        .skill-card p, .service-card p, .project-card p { color: var(--muted); font-size: 13px; }
        .skill-icon { color: var(--gold); font-size: 25px; margin-bottom: 12px; }

        .projects-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 22px; }
        .project-number { color: var(--gold); font-family: 'Outfit'; font-size: 13px; letter-spacing: 2px; }
        .project-card h3 { font-family: 'Outfit'; font-size: 22px; margin: 12px 0; }
        .project-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 20px; }
        .project-tags span { color: var(--gold-light); background: rgba(217,173,85,.09); border: 1px solid rgba(217,173,85,.18); padding: 5px 9px; border-radius: 3px; font-size: 10px; }

        .services-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .service-icon { font-size: 26px; color: var(--gold); margin-bottom: 13px; }

        .repair-section {
            background: linear-gradient(135deg, #0e2037, #081426);
        }

        .repair-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 35px;
        }

        .repair-card {
            background: rgba(255,255,255,.025);
            border: 1px solid rgba(217,173,85,.2);
            padding: 27px 23px;
            border-radius: 7px;
            transition: .3s ease;
        }

        .repair-card:hover {
            transform: translateY(-5px);
            border-color: var(--gold);
            background: rgba(217,173,85,.06);
        }

        .repair-icon {
            color: var(--gold);
            font-size: 30px;
            margin-bottom: 16px;
        }

        .repair-card h3 {
            color: var(--gold-light);
            font-family: 'Outfit';
            font-size: 19px;
            margin-bottom: 13px;
        }

        .repair-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        .repair-note {
            margin-top: 30px;
            padding: 22px;
            border-left: 3px solid var(--gold);
            background: rgba(217,173,85,.06);
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        @media (max-width: 800px) {
            .repair-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 560px) {
            .repair-grid { grid-template-columns: 1fr; }
        }
        .contact-section {
            background: linear-gradient(120deg, #10233d, #081426);
            text-align: center;
        }

        .contact-section .section-heading { margin-bottom: 20px; }
        .contact-section .section-heading p { margin-left: auto; margin-right: auto; }
        .contact-details { color: var(--muted); margin: 25px 0; font-size: 14px; }

        footer { border-top: 1px solid var(--line); padding: 25px 0; color: var(--muted); font-size: 12px; }
        .footer-inner { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
        .gold { color: var(--gold); }

        @media (max-width: 800px) {
            .navbar { padding: 16px 0; align-items: flex-start; flex-direction: column; }
            nav { width: 100%; gap: 17px; overflow-x: auto; padding-bottom: 5px; }
            nav a { white-space: nowrap; }
            .about-grid { grid-template-columns: 1fr; gap: 30px; }
            .skills-grid, .services-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 560px) {
            section { padding: 70px 0; }
            .hero { min-height: 600px; }
            .hero-content { padding: 75px 0; }
            .projects-grid, .skills-grid, .services-grid { grid-template-columns: 1fr; }
            .footer-inner { flex-direction: column; }
        }
    </style>
</head>
<body>

<header>
    <div class="container navbar">
        <a href="#home" class="brand">NSUBUGA<span>.</span></a>
        <nav>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#skills">Skills</a>
            <a href="#projects">Projects</a>
            <a href="#services">Services</a>
            <a href="#laptop-repair">Laptop Repair</a>
            <a href="#contact" class="nav-contact">Contact</a>
        </nav>
    </div>
</header>

<main>
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <div class="eyebrow">Welcome to my professional portfolio</div>
                <h1>NSUBUGA<br><span>ABDALLAH</span></h1>
                <h2>Laravel &amp; PHP Developer</h2>
                <p class="hero-description">
                    I build modern web applications, e-commerce platforms and database-driven systems.
                    My focus is creating practical digital solutions that help businesses work smarter and grow.
                </p>
                <div class="hero-actions">
                    <a href="#projects" class="button button-gold">EXPLORE MY PROJECTS</a>
                    <a href="#contact" class="button button-outline">GET IN TOUCH</a>
                    <a href="{{ asset('downloads/Nsubuga_Abdallah_CV.pdf') }}" class="button button-gold" download>DOWNLOAD MY CV ↓</a>
                </div>
                <p class="location"><span>●</span> KAMPALA, UGANDA &nbsp; | &nbsp; WEB APPLICATIONS · E-COMMERCE · DATABASE SYSTEMS</p>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="container">
            <div class="about-grid">
                <div class="about-copy">
                    <div class="section-heading">
                        <div class="section-label">A little about me</div>
                        <h2>Building useful digital experiences.</h2>
                    </div>
                    <p>
                        I am Nsubuga Abdallah, a web developer focused on PHP and the Laravel framework.
                        I enjoy turning business requirements into functional, well-organised web applications.
                    </p>
                    <p>
                        My work includes developing business management systems, online platforms,
                        administrative dashboards, database workflows and responsive websites.
                    </p>
                    <p>
                        I value practical problem-solving, maintainable code and systems designed
                        around the real needs of the people who use them.
                    </p>
                    <div class="about-highlight">
                        My goal is to deliver reliable technology solutions that make everyday
                        business operations easier, more efficient and more accessible.
                    </div>
                </div>
                <div class="focus-card">
                    <div class="big-mark">&lt;/&gt;</div>
                    <h3>Technology &amp; Innovation</h3>
                    <p>Developing business-focused web solutions through modern PHP development,
                    structured databases and thoughtful user experiences.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="skills-section" id="skills">
        <div class="container">
            <div class="section-heading">
                <div class="section-label">My technical toolkit</div>
                <h2>Skills &amp; Technologies</h2>
                <p>Technologies and development areas I work with across my projects.</p>
            </div>

            <div class="skills-grid">
                <div class="skill-card"><div class="skill-icon">&lt;/&gt;</div><h3>PHP &amp; Laravel</h3><p>Backend development, routing, controllers, models and application architecture.</p></div>
                <div class="skill-card"><div class="skill-icon">▤</div><h3>Database Systems</h3><p>Database design, relationships, migrations, queries and data management.</p></div>
                <div class="skill-card"><div class="skill-icon">◇</div><h3>HTML &amp; CSS</h3><p>Responsive layouts, modern interfaces and structured web pages.</p></div>
                <div class="skill-card"><div class="skill-icon">✳</div><h3>JavaScript</h3><p>Interactive user interfaces and browser-side functionality.</p></div>
                <div class="skill-card"><div class="skill-icon">▣</div><h3>E-Commerce Systems</h3><p>Online product catalogues, shopping workflows and business platforms.</p></div>
                <div class="skill-card"><div class="skill-icon">⚙</div><h3>System Development</h3><p>Admin dashboards, business workflows, reports and application management.</p></div>
            </div>
        </div>
    </section>

    <section class="projects-section" id="projects">
        <div class="container">
            <div class="section-heading">
                <div class="section-label">Selected work</div>
                <h2>Projects &amp; Experience</h2>
                <p>A selection of platforms and applications I have been developing.</p>
            </div>

            <div class="projects-grid">
                <article class="project-card">
                    <div class="project-number">PROJECT 01</div>
                    <h3>Havannah ICT Solutions</h3>
                    <p>A Laravel-based business management platform covering sales, POS, inventory,
                    purchases, customers, suppliers, repairs, accounting, reports and administration.</p>
                    <div class="project-tags"><span>Laravel</span><span>PHP</span><span>SQLite / MySQL</span><span>Business Systems</span></div>
                </article>

                <article class="project-card">
                    <div class="project-number">PROJECT 02</div>
                    <h3>Akashana Technologies Ltd</h3>
                    <p>An e-commerce and business platform for electrical and electronic equipment,
                    with website content management and regional delivery requirements.</p>
                    <div class="project-tags"><span>Laravel</span><span>PHP</span><span>E-Commerce</span><span>CMS</span></div>
                </article>

                <article class="project-card">
                    <div class="project-number">PROJECT 03</div>
                    <h3>Havannah Decoration Event</h3>
                    <p>An event services website and management system focused on event enquiries,
                    bookings, service presentation, gallery and equipment workflows.</p>
                    <div class="project-tags"><span>Laravel</span><span>PHP</span><span>Bookings</span><span>Management</span></div>
                </article>

                <article class="project-card">
                    <div class="project-number">PROJECT 04</div>
                    <h3>Trading Hub</h3>
                    <p>A trading-related project featuring technical trading indicators.</p>
                    <div class="project-tags"><span>Web Development</span><span>Trading Indicators</span></div>
                </article>
            </div>
        </div>
    </section>

    <section id="services">
        <div class="container">
            <div class="section-heading">
                <div class="section-label">What I can help build</div>
                <h2>Development Services</h2>
                <p>Practical development services for individuals, startups and businesses.</p>
            </div>

            <div class="services-grid">
                <div class="service-card"><div class="service-icon">⌘</div><h3>Custom Web Applications</h3><p>Business systems and web applications built around specific operational needs.</p></div>
                <div class="service-card"><div class="service-icon">▣</div><h3>E-Commerce Development</h3><p>Online stores, product catalogues and digital shopping experiences.</p></div>
                <div class="service-card"><div class="service-icon">▤</div><h3>Database Solutions</h3><p>Structured databases, data workflows and application integrations.</p></div>
                <div class="service-card"><div class="service-icon">⚙</div><h3>Admin Dashboards</h3><p>Management interfaces for controlling content, users and business operations.</p></div>
                <div class="service-card"><div class="service-icon">◎</div><h3>Website Development</h3><p>Responsive websites designed to present businesses and their services.</p></div>
                <div class="service-card"><div class="service-icon">↗</div><h3>System Improvements</h3><p>Feature development, maintenance and improvements to existing applications.</p></div>
            </div>
        </div>
    </section>

    <section class="repair-section" id="laptop-repair">
        <div class="container">
            <div class="section-heading">
                <div class="section-label">Hardware Engineering & Technical Expertise</div>
                <h2>Advanced Laptop Repair</h2>
                <p>
                    Beyond software development, I work with laptop hardware diagnostics,
                    motherboard-level troubleshooting and advanced repair solutions.
                </p>
            </div>

            <div class="repair-grid">

                <article class="repair-card">
                    <div class="repair-icon">⌘</div>
                    <h3>Chip-Level Motherboard Repair</h3>
                    <p>
                        Component-level motherboard diagnosis, micro-soldering,
                        IC and MOSFET replacement, charging circuit repairs,
                        power faults and short-circuit troubleshooting.
                    </p>
                </article>

                <article class="repair-card">
                    <div class="repair-icon">▣</div>
                    <h3>BIOS Editing & Flashing</h3>
                    <p>
                        BIOS chip programming, firmware editing, SPI and EEPROM
                        programming, corrupted BIOS recovery and firmware
                        troubleshooting.
                    </p>
                </article>

                <article class="repair-card">
                    <div class="repair-icon">◉</div>
                    <h3>Water Damage Restoration</h3>
                    <p>
                        Liquid-damage assessment, motherboard corrosion treatment,
                        circuit cleaning, component inspection and board-level
                        restoration.
                    </p>
                </article>

                <article class="repair-card">
                    <div class="repair-icon">⚡</div>
                    <h3>Power & Charging Problems</h3>
                    <p>
                        No-power diagnosis, charging faults, battery issues,
                        DC jack problems, voltage rail measurements and
                        power circuit troubleshooting.
                    </p>
                </article>

                <article class="repair-card">
                    <div class="repair-icon">◎</div>
                    <h3>General Laptop Repairs</h3>
                    <p>
                        Screen replacement, keyboard and touchpad faults,
                        RAM and SSD upgrades, overheating, cooling systems
                        and hardware replacement.
                    </p>
                </article>

                <article class="repair-card">
                    <div class="repair-icon">⌕</div>
                    <h3>Advanced Hardware Diagnostics</h3>
                    <p>
                        Motherboard fault tracing, component testing,
                        voltage measurements, display faults and
                        systematic hardware fault isolation.
                    </p>
                </article>

            </div>

            <div class="repair-note">
                <strong class="gold">Technical approach:</strong>
                Every repair begins with diagnosis and fault identification.
                The objective is to identify the underlying hardware problem
                and determine the appropriate repair solution.
            </div>

            <div class="hero-actions" style="margin-top:30px;">
                <a href="#contact" class="button button-gold">
                    REQUEST LAPTOP REPAIR
                </a>
            </div>
        </div>
    </section>
    <section class="contact-section" id="contact">
        <div class="container">
            <div class="section-heading">
                <div class="section-label">Let's work together</div>
                <h2>Have a project in mind?</h2>
                <p>I am interested in connecting with businesses, teams and clients who need
                web development, Laravel applications or database-driven solutions.</p>
            </div>
            <div class="contact-details"><a href="mailto:nakayanja2018@gmail.com">nakayanja2018@gmail.com</a><br><br><a href="tel:+256779281283">+256 779 281283</a> &nbsp; | &nbsp; <a href="tel:+256701826605">+256 701 826605</a><br><br>Kampala, Uganda</div>
            <div class="hero-actions" style="justify-content:center;">
    <a href="mailto:nakayanja2018@gmail.com" class="button button-gold">CONTACT ME BY EMAIL</a>
    <a href="https://wa.me/256779281283" target="_blank" rel="noopener noreferrer" class="button button-outline">WHATSAPP 1</a>
    <a href="https://wa.me/256701826605" target="_blank" rel="noopener noreferrer" class="button button-outline">WHATSAPP 2</a>
</div>
            <p style="color:var(--muted);font-size:11px;margin-top:15px;">Available for professional opportunities, collaborations and project discussions.</p>
        </div>
    </section>
</main>

<footer>
    <div class="container footer-inner">
        <div>© {{ date('Y') }} <span class="gold">Nsubuga Abdallah</span>. All rights reserved.</div>
        <div>Laravel &amp; PHP Developer · Kampala, Uganda</div>
    </div>
</footer>

</body>
</html>



