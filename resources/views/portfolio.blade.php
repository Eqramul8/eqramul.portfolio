<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Eqramul Hasan Tomal — Full-Stack Software Engineer building modern web applications and reliable digital products.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Eqramul Hasan Tomal | Full-Stack Software Engineer">
    <meta property="og:description" content="Full-Stack Software Engineer building modern, accessible, and scalable web experiences.">
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%234f46e5'/%3E%3Cstop offset='100%25' stop-color='%2306b6d4'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Cpath d='M18 22l12 10-12 10M34 42h13' stroke='%23ffffff' stroke-width='5' stroke-linecap='round' stroke-linejoin='round' fill='none'/%3E%3C/svg%3E">
    <title>Eqramul Hasan Tomal | Full-Stack Software Engineer</title>

    <!-- Google Fonts: Space Grotesk, Plus Jakarta Sans, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons 1.11.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Prevent theme FOUC before first paint -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('eqramul_portfolio_theme');
                var theme = (saved === 'light' || saved === 'dark')
                    ? saved
                    : (window.matchMedia && window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
        })();
    </script>

    <!-- Custom Portfolio Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <!-- Accessibility Skip Link -->
    <a href="#mainContent" class="skip-to-content">Skip to main content</a>

    <!-- Top Hairline Scroll Reading Progress Bar -->
    <div class="scroll-progress-bar" id="scrollProgressBar" aria-hidden="true"></div>

    <!-- Ambient Background Glow Orbs -->
    <div class="ambient-glow ambient-glow-1"></div>
    <div class="ambient-glow ambient-glow-2"></div>

    <!-- ======================================================================
         NAVIGATION BAR 1: MAIN STICKY GLASS NAVBAR
         ====================================================================== -->
    <header class="main-navbar sticky-top" id="mainNavbar">
        <div class="container">
            <nav class="navbar navbar-expand-lg p-0" aria-label="Primary navigation">
                <!-- Brand Logo -->
                <a class="navbar-brand-box" href="#home">
                    <span class="brand-logo-mark" aria-hidden="true"><i class="bi bi-terminal-fill"></i></span>
                    <span>Eqramul<span class="brand-dot">.dev</span></span>
                </a>

                <!-- Desktop Navigation Links -->
                <div class="collapse navbar-collapse justify-content-center" id="desktopNavbarContent">
                    <ul class="navbar-nav align-items-center gap-1" id="mainNavLinks">
                        <li class="nav-item"><a class="nav-link active" href="#home" aria-current="location">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
                        <li class="nav-item"><a class="nav-link" href="#resume">Experience</a></li>
                        <li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>
                        <li class="nav-item"><a class="nav-link" href="#testimonials">Reviews</a></li>
                        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                    </ul>
                </div>

                <!-- Right Action Controls: Command Palette + Dark/Light Toggle + Mobile Hamburger -->
                <div class="d-flex align-items-center gap-2">
                    <!-- Command Palette Trigger (Ctrl+K) -->
                    <button type="button" class="nav-cmd-btn d-none d-md-inline-flex font-mono" id="navCmdPaletteBtn" title="Open Quick Command Palette (Ctrl+K)" aria-label="Open Command Palette">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span>⌘K</span>
                    </button>

                    <!-- Dark / Light Theme Toggle Button (WCAG AA Verified) -->
                    <button type="button" class="nav-icon-btn" id="quickThemeToggleBtn" title="Switch between Obsidian Dark and Daylight Clean" aria-label="Switch to Daylight Clean mode" aria-pressed="false">
                        <i class="bi bi-moon-stars-fill" id="quickThemeIcon" aria-hidden="true"></i>
                    </button>

                    <!-- Mobile Offcanvas Hamburger Trigger (< 992px) -->
                    <button class="nav-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-controls="mobileNavDrawer" aria-label="Open Navigation Menu">
                        <i class="bi bi-list fs-4" aria-hidden="true"></i>
                    </button>
                </div>
            </nav>
        </div>
    </header>

    <!-- ======================================================================
         NAVIGATION BAR 3: MOBILE OFFCANVAS DRAWER MENU (< 992px)
         ====================================================================== -->
    <div class="offcanvas offcanvas-end custom-offcanvas" tabindex="-1" id="mobileNavDrawer" aria-labelledby="mobileNavDrawerLabel">
        <div class="offcanvas-header">
            <a class="navbar-brand-box" href="#home" id="mobileNavDrawerLabel">
                <span class="brand-logo-mark" aria-hidden="true"><i class="bi bi-terminal-fill"></i></span>
                <span>Eqramul<span class="brand-dot">.dev</span></span>
            </a>
            <button type="button" class="nav-icon-btn" data-bs-dismiss="offcanvas" aria-label="Close Menu">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>
        <div class="offcanvas-body d-flex flex-column justify-content-between">
            <div>
                <p class="font-mono small text-muted text-uppercase mb-2">Navigation Menu</p>
                <ul class="mobile-nav-list">
                    <li><a href="#home" class="mobile-nav-link active" aria-current="location"><i class="bi bi-house-door" aria-hidden="true"></i><span>Home</span></a></li>
                    <li><a href="#skills" class="mobile-nav-link"><i class="bi bi-cpu" aria-hidden="true"></i><span>Skills &amp; Tech Stack</span></a></li>
                    <li><a href="#resume" class="mobile-nav-link"><i class="bi bi-briefcase" aria-hidden="true"></i><span>Experience &amp; Education</span></a></li>
                    <li><a href="#projects" class="mobile-nav-link"><i class="bi bi-code-square" aria-hidden="true"></i><span>Portfolio Projects</span></a></li>
                    <li><a href="#testimonials" class="mobile-nav-link"><i class="bi bi-chat-quote" aria-hidden="true"></i><span>Reviews</span></a></li>
                    <li><a href="#contact" class="mobile-nav-link"><i class="bi bi-envelope-paper" aria-hidden="true"></i><span>Direct Contact</span></a></li>
                </ul>

                <!-- Mobile Appearance Toggle (2 WCAG AA Verified Themes) -->
                <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                    <p class="font-mono small text-muted text-uppercase mb-2">Appearance</p>
                    <div class="theme-mode-grid">
                        <button type="button" class="theme-mode-btn active" data-set-theme="dark" aria-pressed="true">
                            <i class="bi bi-moon-stars-fill" aria-hidden="true"></i><span>Obsidian Dark</span>
                        </button>
                        <button type="button" class="theme-mode-btn" data-set-theme="light" aria-pressed="false">
                            <i class="bi bi-sun-fill" aria-hidden="true"></i><span>Daylight Clean</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Footer CTA -->
            <div class="mt-4 pt-3 border-top border-secondary border-opacity-25 d-grid gap-2">
                <a href="{{ asset('assets/Eqramul_CV.pdf') }}" download="Eqramul_CV.pdf" data-resume-path="{{ asset('assets/Eqramul_CV.pdf') }}" class="btn-outline-glass w-100 download-cv-btn">
                    <i class="bi bi-download" aria-hidden="true"></i><span>Download Resume (PDF)</span>
                </a>
                <a href="#leaveMessageCard" class="btn-accent w-100 mobile-close-trigger" data-focus-target="#contactName">
                    <i class="bi bi-chat-dots-fill" aria-hidden="true"></i><span>Leave a Message</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ======================================================================
         MAIN CONTENT AREA
         Order: Hero -> Skills (Buttons) -> Experience & Education -> Projects -> Reviews -> Direct Contact
         ====================================================================== -->
    <main id="mainContent" tabindex="-1">

        <!-- ==================================================================
             SECTION 1: HERO BANNER (#home) — Modern Atmospheric 3D Engineering Stage
             ================================================================== -->
        <section class="hero-section ak-hero-section" id="home">
            <div class="hero-spotlight-layer" aria-hidden="true"></div>
            <div class="container position-relative z-2">
                <div class="row align-items-lg-stretch g-4 g-xl-5 hero-aligned-row">
                    <!-- Left Column: Editorial Identity, Animated Backend Role, Cyber-HUD Resume & Social Dock -->
                    <div class="col-lg-6 d-flex">
                        <div class="ak-hero-left w-100">
                            <div class="ak-hero-intro">
                                <!-- Clean Editorial Display Heading -->
                                <div class="ak-reveal" style="--ak-delay: 0.06s;">
                                    <h1 class="ak-hero-heading">
                                        <span class="ak-hello-line"><span class="ak-hello-dash" aria-hidden="true"></span>Hi, I'm</span>
                                        <span class="ak-name-display">Eqramul Hasan <span class="ak-name-accent">Tomal</span></span>
                                    </h1>
                                </div>

                                <!-- Animated Backend Role & Fixed Second-Line Architecture Subtitle (Zero CLS) -->
                                <div class="ak-reveal" style="--ak-delay: 0.14s;">
                                    <div class="ak-role-panel">
                                        <h2 class="ak-role-subtitle font-mono">
                                            <span class="ak-role-line">
                                                <span class="ak-role-prompt" aria-hidden="true">&gt;</span>
                                                <span class="ak-role-primary" id="heroRoleTypewriter">Full-Stack Software Engineer</span><span class="ak-role-cursor" aria-hidden="true"></span>
                                            </span>
                                            <span class="ak-role-comment">// Modern Web &amp; Digital Product Builder</span>
                                        </h2>
                                    </div>
                                </div>

                                <!-- High-Contrast Scannable Engineering Bio -->
                                <div class="ak-reveal" style="--ak-delay: 0.22s;">
                                    <p class="ak-hero-desc">
                                        Designing and building polished web experiences with <strong class="hero-tech-hl">JavaScript</strong>, <strong class="hero-tech-hl">React</strong>, <strong class="hero-tech-hl">Node.js</strong>, <strong class="hero-tech-hl">modern CSS</strong>, and a strong focus on performance.
                                    </p>
                                </div>

                                <!-- Signature Chamfered Cyber-HUD Download Resume Bar + Animated Download Gesture -->
                                <div class="ak-reveal" style="--ak-delay: 0.3s;">
                                    <div class="yd-hud-resume-shell">
                                        <a href="{{ asset('assets/Eqramul_CV.pdf') }}" download="Eqramul_CV.pdf" class="yd-hud-resume-btn download-cv-btn" id="heroTerminalResumeBtn" data-resume-path="{{ asset('assets/Eqramul_CV.pdf') }}" aria-label="Download Resume PDF (Eqramul_CV.pdf)">
                                            <span class="yd-hud-resume-inner">
                                                <!-- Left Zone: CV Mark + Vertical Divider + Title & Metadata -->
                                                <span class="yd-hud-left">
                                                    <span class="yd-hud-mark font-mono" aria-hidden="true">CV</span>
                                                    <span class="yd-hud-divider" aria-hidden="true"></span>
                                                    <span class="yd-hud-copy">
                                                        <span class="yd-hud-title">Download Resume</span>
                                                        <span class="yd-hud-sub font-mono">
                                                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                                            <span>Eqramul_CV.pdf</span>
                                                        </span>
                                                    </span>
                                                </span>

                                                <!-- Center-Right Animated Circular Medallion (Signals Download Action) -->
                                                <span class="yd-hud-medallion" aria-hidden="true">
                                                    <span class="yd-hud-ring-core">
                                                        <svg class="yd-hud-dl-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                            <g class="yd-dl-arrow-group">
                                                                <line x1="12" y1="4" x2="12" y2="14"></line>
                                                                <polyline points="8 10.5 12 14.5 16 10.5"></polyline>
                                                            </g>
                                                            <path class="yd-dl-tray" d="M5 17v1.5A1.5 1.5 0 0 0 6.5 20h11a1.5 1.5 0 0 0 1.5-1.5V17"></path>
                                                        </svg>
                                                    </span>
                                                </span>

                                                <!-- Right Zone: Subtle Action Status Cue -->
                                                <span class="yd-hud-right font-mono">
                                                    <span class="yd-hud-action-default">GET PDF</span>
                                                    <span class="yd-hud-action-hover">SAVE CV</span>
                                                    <span class="yd-hud-chevrons" aria-hidden="true">
                                                        <i class="bi bi-chevron-down"></i>
                                                        <i class="bi bi-chevron-down"></i>
                                                    </span>
                                                </span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Social Connect Dock (Baseline-Aligned with Run Profile & View Projects) -->
                            <div class="ak-reveal" style="--ak-delay: 0.38s;">
                                <div class="yd-hero-social-dock" aria-label="Social and direct contact links">
                                    <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="yd-social-pill" aria-label="GitHub Profile">
                                        <span class="yd-social-icon yd-si-github" aria-hidden="true"><i class="bi bi-github"></i></span>
                                        <span class="yd-social-label">GitHub</span>
                                    </a>
                                    <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="yd-social-pill" aria-label="GitHub Projects">
                                        <span class="yd-social-icon yd-si-linkedin" aria-hidden="true"><i class="bi bi-linkedin"></i></span>
                                        <span class="yd-social-label">LinkedIn</span>
                                    </a>
                                    <a href="mailto:contact@eqramul.dev" class="yd-social-pill" aria-label="Send Email">
                                        <span class="yd-social-icon yd-si-email" aria-hidden="true"><i class="bi bi-envelope-fill"></i></span>
                                        <span class="yd-social-label">Email</span>
                                    </a>
                                    <a href="https://wa.me/8801700000000" target="_blank" rel="noopener noreferrer" class="yd-social-pill" aria-label="Chat on WhatsApp">
                                        <span class="yd-social-icon yd-si-whatsapp" aria-hidden="true"><i class="bi bi-whatsapp"></i></span>
                                        <span class="yd-social-label">WhatsApp</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Backend Code IDE Stage + Primary View Projects CTA -->
                    <div class="col-lg-6 d-flex">
                        <div class="ak-hero-right w-100 ak-reveal" style="--ak-delay: 0.18s;">
                            <div class="hero-ide-stage-wrap">
                                <!-- Subtle Ambient Aura Behind IDE -->
                                <div class="hero-ide-aura" aria-hidden="true"></div>

                                <!-- 3D Perspective Tilt Wrapper -->
                                <div class="ak-tilt-stage" id="akHeroTiltCard">
                                    <div class="ak-code-terminal">
                                        <!-- Authentic Backend IDE Multi-Language Tab Header -->
                                        <div class="ak-terminal-bar font-mono">
                                            <div class="ak-dots" aria-hidden="true">
                                                <span class="ak-dot red"></span>
                                                <span class="ak-dot yellow"></span>
                                                <span class="ak-dot green"></span>
                                            </div>
                                            <div class="ak-ide-tabs" role="tablist" aria-label="Backend Engineer Code Examples">
                                                <button type="button" class="ak-file-tab active" id="ideTabCs" data-ide-tab="cs" role="tab" aria-selected="true" aria-controls="akIdePanel" tabindex="0">
                                                    <i class="bi bi-filetype-cs text-accent" aria-hidden="true"></i>
                                                    <span>Developer.cs</span>
                                                </button>
                                                <button type="button" class="ak-file-tab" id="ideTabPhp" data-ide-tab="php" role="tab" aria-selected="false" aria-controls="akIdePanel" tabindex="-1">
                                                    <i class="bi bi-filetype-php text-warning" aria-hidden="true"></i>
                                                    <span>Engineer.php</span>
                                                </button>
                                                <button type="button" class="ak-file-tab" id="ideTabSql" data-ide-tab="sql" role="tab" aria-selected="false" aria-controls="akIdePanel" tabindex="-1">
                                                    <i class="bi bi-filetype-sql text-info" aria-hidden="true"></i>
                                                    <span>Profile.sql</span>
                                                </button>
                                            </div>
                                            <div class="ak-terminal-meta d-none d-xl-inline-flex">
                                                <span id="akIdeLangShort">C#</span>
                                                <span class="opacity-50">•</span>
                                                <span>UTF-8</span>
                                            </div>
                                        </div>

                                        <!-- Terminal Code Body: Live Auto-Typing Backend Profile -->
                                        <div class="ak-terminal-body font-mono" id="akIdePanel" role="tabpanel" aria-labelledby="ideTabCs">
                                            <div class="ak-typed-code" id="akAutoTypeContainer"></div>
                                        </div>

                                        <!-- Interactive Execution Output Console (Revealed on "Run Profile") -->
                                        <div class="ak-ide-console font-mono" id="akIdeConsole" role="status" aria-live="polite" hidden>
                                            <div class="ak-console-bar">
                                                <span class="ak-console-title">
                                                    <span class="ak-console-badge" id="akConsoleBadge">200 OK</span>
                                                    <span class="ak-console-cmd" id="akConsoleCmd">$ dotnet run --configuration Release</span>
                                                </span>
                                                <button type="button" class="ak-console-close" id="akConsoleCloseBtn" aria-label="Close console output">
                                                    <i class="bi bi-x" aria-hidden="true"></i>
                                                </button>
                                            </div>
                                            <div class="ak-console-lines">
                                                <div class="ak-console-line" id="akConsoleLine1"></div>
                                                <div class="ak-console-line ak-console-line-muted" id="akConsoleLine2"></div>
                                            </div>
                                        </div>

                                        <!-- Authentic IDE Bottom Status Bar -->
                                        <div class="ak-terminal-statusbar font-mono">
                                            <div class="ak-sb-left">
                                                <span class="ak-sb-branch"><i class="bi bi-git" aria-hidden="true"></i> main</span>
                                                <span class="ak-sb-ok"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> 0 errors</span>
                                            </div>
                                            <div class="ak-sb-right">
                                                <span id="akIdeLangFull">C# (.NET 8)</span>
                                                <span class="d-none d-sm-inline opacity-50">•</span>
                                                <span class="d-none d-sm-inline text-accent">Ready</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Balanced Under-IDE Controls (Sleek Terminal Replay + Accent View Projects with git log popup) -->
                            <div class="yd-terminal-actions">
                                <button type="button" class="yd-term-action-btn yd-term-btn-glass yd-term-btn-run font-mono" id="akReplayCodeBtn" title="Replay live typing animation">
                                    <span class="run-play-dot" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                                    <span>Run Profile</span>
                                </button>
                                <div class="yd-view-projects-wrap">
                                    <!-- Terminal git log Hover Popup Card -->
                                    <div class="yd-gitlog-popup font-mono" id="heroGitLogPopup" role="tooltip">
                                        <div class="yd-gitlog-header">
                                            <span class="yd-gitlog-dollar">$</span>
                                            <span class="yd-gitlog-cmd">git log --oneline -3</span>
                                        </div>
                                        <div class="yd-gitlog-list" id="heroGitLogList">
                                            <div class="yd-gitlog-item">
                                                <span class="yd-gitlog-hash">a3f9c1</span>
                                                <span class="yd-gitlog-msg">feat: E-commerce REST API</span>
                                            </div>
                                            <div class="yd-gitlog-item">
                                                <span class="yd-gitlog-hash">7be204</span>
                                                <span class="yd-gitlog-msg">feat: HR &amp; Payroll System</span>
                                            </div>
                                            <div class="yd-gitlog-item">
                                                <span class="yd-gitlog-hash">1c88de</span>
                                                <span class="yd-gitlog-msg">fix: Inventory query 4× faster</span>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="#projects" class="yd-term-action-btn yd-term-btn-primary font-mono w-100" id="heroViewProjectsBtn">
                                        <i class="bi bi-code-square" aria-hidden="true"></i>
                                        <span>View Projects</span>
                                        <i class="bi bi-arrow-right-short fs-5" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subtle Desktop Scroll Cue -->
            <a href="#skills" class="hero-scroll-cue font-mono d-none d-lg-inline-flex" aria-label="Scroll to Skills">
                <span>Scroll to explore</span>
                <i class="bi bi-chevron-double-down" aria-hidden="true"></i>
            </a>
        </section>

        <!-- ==================================================================
             SECTION 2: FULL-STACK SKILLS & TECHNOLOGIES (#skills)
             Abhishek-Inspired # Skills.json + 3D Drag-to-Explore Skills Universe + Filterable Skill Buttons
             ================================================================== -->
        <section class="section-padding section-alt ak-skills-section" id="skills">
            <div class="container">
                <!-- Terminal Section Header (# Skills.json) -->
                <div class="ak-section-header mb-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                        <div>
                            <h2 class="ak-terminal-section-title font-mono mb-1">
                                <span class="ak-title-icon"><i class="bi bi-cpu"></i></span>
                                <span># Skills.json</span>
                            </h2>
                            <p class="section-subtitle mb-0">
                                Filter by engineering domain or select any technology below to inspect my core stack.
                            </p>
                        </div>

                        <!-- Skills Category Filter Tabs (All | Backend | Frontend | Database | DevOps) -->
                        <div class="filter-nav-wrap mb-0" id="skillsFilterNav" role="group" aria-label="Filter skills by engineering domain">
                            <button type="button" class="filter-tab-btn active" data-skill-filter="all" aria-pressed="true">
                                <i class="bi bi-grid-fill" aria-hidden="true"></i><span>All</span><span class="filter-count">40</span>
                            </button>
                            <button type="button" class="filter-tab-btn" data-skill-filter="backend" aria-pressed="false">
                                <i class="bi bi-hdd-network-fill" aria-hidden="true"></i><span>Backend</span><span class="filter-count">12</span>
                            </button>
                            <button type="button" class="filter-tab-btn" data-skill-filter="frontend" aria-pressed="false">
                                <i class="bi bi-window-fullscreen" aria-hidden="true"></i><span>Frontend</span><span class="filter-count">10</span>
                            </button>
                            <button type="button" class="filter-tab-btn" data-skill-filter="database" aria-pressed="false">
                                <i class="bi bi-database-fill-check" aria-hidden="true"></i><span>Database</span><span class="filter-count">9</span>
                            </button>
                            <button type="button" class="filter-tab-btn" data-skill-filter="devops" aria-pressed="false">
                                <i class="bi bi-tools" aria-hidden="true"></i><span>DevOps</span><span class="filter-count">9</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2-Column Layout: Left = Interactive 3D Skills Universe Globe | Right = skill_tree.json Terminal Card -->
                <div class="row align-items-center g-4">
                    <!-- Left Column: Interactive 3D Skills Universe Sphere (Decorative visual on tablet/desktop) -->
                    <div class="col-lg-5 ak-globe-col">
                        <div class="ak-globe-stage" aria-hidden="true">
                            <div class="ak-globe-canvas-wrap" id="skillsGlobeContainer">
                                <div class="ak-globe-glow"></div>
                                <div class="ak-globe-scene" id="skillsGlobeScene"></div>
                            </div>
                            <div class="text-center mt-3">
                                <div class="ak-globe-hint font-mono">
                                    <span class="text-accent">&gt;</span>
                                    <i class="bi bi-globe2 text-accent"></i>
                                    <span>Drag / swipe to explore</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: skill_tree.json Gradient-Border Terminal Card with Interactive Skill Buttons -->
                    <div class="col-lg-7">
                        <div class="ak-skill-tree-card">
                            <div class="ak-skill-tree-header font-mono">
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <div class="ak-dots me-1" aria-hidden="true">
                                        <span class="ak-dot red"></span>
                                        <span class="ak-dot yellow"></span>
                                        <span class="ak-dot green"></span>
                                    </div>
                                    <span class="text-muted">skill_tree.json</span>
                                    <span class="text-muted" aria-hidden="true">-</span>
                                    <span class="text-success" aria-hidden="true">$</span>
                                    <span class="text-accent" id="akSkillCmdText" aria-live="polite">cat full_stack_skills.json</span>
                                </div>
                                <span class="skill-core-legend font-mono"><span class="skill-core-dot" aria-hidden="true"></span>Core Stack</span>
                            </div>

                            <div class="ak-skill-tree-body" id="skillsGrid">
                                <!-- 1. Backend Engineering -->
                                <div class="ak-skill-group skill-item" data-category="backend">
                                    <div class="ak-skill-json-key font-mono">
                                        <i class="bi bi-hdd-network-fill text-accent me-1" aria-hidden="true"></i>"Backend Engineering (PHP Laravel &amp; C# .NET)"
                                    </div>
                                    <div class="skill-buttons-wrap">
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="PHP 8+" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-code-slash" aria-hidden="true"></i><span>PHP 8+</span></button>
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="Laravel" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-layers-fill" aria-hidden="true"></i><span>Laravel Framework</span></button>
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="C#" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-braces" aria-hidden="true"></i><span>C#</span></button>
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="ASP.NET Core" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-hdd-rack-fill" aria-hidden="true"></i><span>ASP.NET Core (.NET 8)</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node=".NET MVC" aria-pressed="false"><i class="bi bi-diagram-2-fill" aria-hidden="true"></i><span>ASP.NET Core MVC</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Web API" aria-pressed="false"><i class="bi bi-cloud-check-fill" aria-hidden="true"></i><span>.NET Web API</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="EF Core" aria-pressed="false"><i class="bi bi-boxes" aria-hidden="true"></i><span>Entity Framework Core</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Eloquent" aria-pressed="false"><i class="bi bi-database-gear" aria-hidden="true"></i><span>Eloquent ORM</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="LINQ" aria-pressed="false"><i class="bi bi-funnel-fill" aria-hidden="true"></i><span>LINQ</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="REST APIs" aria-pressed="false"><i class="bi bi-arrow-left-right" aria-hidden="true"></i><span>RESTful APIs</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="JWT / OAuth2" aria-pressed="false"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i><span>JWT &amp; OAuth2 Auth</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Sanctum" aria-pressed="false"><i class="bi bi-key-fill" aria-hidden="true"></i><span>Laravel Sanctum / Passport</span></button>
                                    </div>
                                </div>

                                <!-- 2. Database & Data Storage -->
                                <div class="ak-skill-group skill-item" data-category="database">
                                    <div class="ak-skill-json-key font-mono">
                                        <i class="bi bi-database-fill-check text-accent me-1" aria-hidden="true"></i>"Database &amp; Data Storage"
                                    </div>
                                    <div class="skill-buttons-wrap">
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="SQL Server" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-server" aria-hidden="true"></i><span>Microsoft SQL Server</span></button>
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="MySQL" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-database-fill" aria-hidden="true"></i><span>MySQL</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="PostgreSQL" aria-pressed="false"><i class="bi bi-hdd-stack-fill" aria-hidden="true"></i><span>PostgreSQL</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="MariaDB" aria-pressed="false"><i class="bi bi-database" aria-hidden="true"></i><span>MariaDB</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Redis" aria-pressed="false"><i class="bi bi-lightning-charge-fill" aria-hidden="true"></i><span>Redis Caching</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="T-SQL" aria-pressed="false"><i class="bi bi-terminal-split" aria-hidden="true"></i><span>T-SQL &amp; Stored Procedures</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Schema Design" aria-pressed="false"><i class="bi bi-diagram-3-fill" aria-hidden="true"></i><span>Relational Schema Design</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Indexing" aria-pressed="false"><i class="bi bi-speedometer2" aria-hidden="true"></i><span>Query Optimization &amp; Indexing</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Migrations" aria-pressed="false"><i class="bi bi-arrow-repeat" aria-hidden="true"></i><span>Database Migrations</span></button>
                                    </div>
                                </div>

                                <!-- 3. Frontend & Responsive UI -->
                                <div class="ak-skill-group skill-item" data-category="frontend">
                                    <div class="ak-skill-json-key font-mono">
                                        <i class="bi bi-window-fullscreen text-accent me-1" aria-hidden="true"></i>"Frontend &amp; Responsive UI"
                                    </div>
                                    <div class="skill-buttons-wrap">
                                        <button type="button" class="skill-tech-btn" data-skill-node="HTML5" aria-pressed="false"><i class="bi bi-filetype-html" aria-hidden="true"></i><span>HTML5</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="CSS3" aria-pressed="false"><i class="bi bi-filetype-css" aria-hidden="true"></i><span>CSS3</span></button>
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="Bootstrap 5" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-bootstrap-fill" aria-hidden="true"></i><span>Bootstrap 5</span></button>
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="JavaScript" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-filetype-js" aria-hidden="true"></i><span>JavaScript (ES6+)</span></button>
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="jQuery & AJAX" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-lightning-fill" aria-hidden="true"></i><span>jQuery &amp; AJAX</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Blade" aria-pressed="false"><i class="bi bi-file-earmark-code-fill" aria-hidden="true"></i><span>Laravel Blade</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Razor Views" aria-pressed="false"><i class="bi bi-window-sidebar" aria-hidden="true"></i><span>ASP.NET Razor Views</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Responsive UI" aria-pressed="false"><i class="bi bi-phone-fill" aria-hidden="true"></i><span>Responsive Web Design</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="DataTables" aria-pressed="false"><i class="bi bi-table" aria-hidden="true"></i><span>jQuery DataTables</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Fetch API" aria-pressed="false"><i class="bi bi-filetype-json" aria-hidden="true"></i><span>JSON &amp; Fetch API</span></button>
                                    </div>
                                </div>

                                <!-- 4. DevOps, Architecture & Tools -->
                                <div class="ak-skill-group skill-item" data-category="devops">
                                    <div class="ak-skill-json-key font-mono">
                                        <i class="bi bi-tools text-accent me-1" aria-hidden="true"></i>"DevOps, Architecture &amp; Tools"
                                    </div>
                                    <div class="skill-buttons-wrap">
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="Git & GitHub" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-git" aria-hidden="true"></i><span>Git &amp; GitHub</span></button>
                                        <button type="button" class="skill-tech-btn skill-btn-highlight" data-skill-node="Docker" data-skill-tier="Core" aria-pressed="false"><i class="bi bi-box-seam-fill" aria-hidden="true"></i><span>Docker</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="IIS & Nginx" aria-pressed="false"><i class="bi bi-hdd-network" aria-hidden="true"></i><span>Windows IIS &amp; Linux Nginx</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="CI/CD" aria-pressed="false"><i class="bi bi-gear-wide-connected" aria-hidden="true"></i><span>CI/CD Pipelines</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Clean Arch" aria-pressed="false"><i class="bi bi-layers-half" aria-hidden="true"></i><span>Clean Architecture</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="MVC / Repo" aria-pressed="false"><i class="bi bi-puzzle-fill" aria-hidden="true"></i><span>MVC &amp; Repository Pattern</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="SOLID & OOP" aria-pressed="false"><i class="bi bi-check2-circle" aria-hidden="true"></i><span>SOLID &amp; OOP Principles</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Swagger" aria-pressed="false"><i class="bi bi-file-code-fill" aria-hidden="true"></i><span>Swagger / OpenAPI</span></button>
                                        <button type="button" class="skill-tech-btn" data-skill-node="Postman" aria-pressed="false"><i class="bi bi-send-check-fill" aria-hidden="true"></i><span>Postman API Testing</span></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             SECTION 3: EXPERIENCE & EDUCATION TIMELINE (#resume)
             ================================================================== -->
        <section class="section-padding" id="resume">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="section-tag"><i class="bi bi-briefcase-fill"></i> Career &amp; Academic Journey</span>
                    <h2 class="section-title mb-0">Experience &amp; <span class="text-gradient">Education Timeline</span></h2>
                </div>

                <div class="row g-5">
                    <!-- Column 1: Work Experience -->
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span class="skill-icon-box"><i class="bi bi-laptop-fill"></i></span>
                            <h3 class="h4 fw-bold mb-0">Work Experience</h3>
                        </div>

                        <div class="timeline-wrapper">
                            <!-- Role 1 -->
                            <div class="surface-card timeline-card">
                                <span class="timeline-dot"></span>
                                <span class="timeline-date">2024 — Present</span>
                                <h4 class="h5 fw-bold mb-1">Senior Backend &amp; Full-Stack Developer</h4>
                                <p class="text-accent small fw-semibold mb-2">TechNova Software Solutions • Full-Time</p>
                                <ul class="timeline-bullets">
                                    <li>Architecting enterprise web apps &amp; RESTful APIs with <strong>C# ASP.NET Core (.NET 8)</strong> and <strong>PHP Laravel</strong>.</li>
                                    <li>Optimizing <strong>SQL Server</strong> &amp; <strong>MySQL</strong> schemas, indexing, and JWT/RBAC security pipelines.</li>
                                </ul>
                                <div class="timeline-tech-row font-mono">
                                    <span>.NET 8</span>
                                    <span>Laravel 11</span>
                                    <span>SQL Server</span>
                                    <span>JWT / RBAC</span>
                                </div>
                            </div>

                            <!-- Role 2 -->
                            <div class="surface-card timeline-card">
                                <span class="timeline-dot"></span>
                                <span class="timeline-date">2022 — 2024</span>
                                <h4 class="h5 fw-bold mb-1">Full-Stack Web Developer (PHP Laravel &amp; .NET)</h4>
                                <p class="text-accent small fw-semibold mb-2">PixelCraft Enterprise Systems • Full-Time</p>
                                <ul class="timeline-bullets">
                                    <li>Delivered <strong>25+ business portals</strong>, ERP modules, multi-vendor commerce platforms, and payment webhooks.</li>
                                    <li>Engineered dynamic AJAX workflows and responsive dashboards across <strong>Laravel</strong> &amp; <strong>ASP.NET Core MVC</strong>.</li>
                                </ul>
                                <div class="timeline-tech-row font-mono">
                                    <span>PHP 8+</span>
                                    <span>ASP.NET MVC</span>
                                    <span>MySQL</span>
                                    <span>jQuery AJAX</span>
                                </div>
                            </div>

                            <!-- Role 3 -->
                            <div class="surface-card timeline-card">
                                <span class="timeline-dot"></span>
                                <span class="timeline-date">2020 — 2022</span>
                                <h4 class="h5 fw-bold mb-1">Junior Web Developer</h4>
                                <p class="text-accent small fw-semibold mb-2">CloudNine Web Studio • Full-Time</p>
                                <ul class="timeline-bullets">
                                    <li>Built custom CRUD business apps, role-based admin panels, and responsive client interfaces.</li>
                                    <li>Maintained relational MySQL schemas, form validation layers, and Bootstrap 5 frontend views.</li>
                                </ul>
                                <div class="timeline-tech-row font-mono">
                                    <span>PHP</span>
                                    <span>MySQL</span>
                                    <span>Bootstrap 5</span>
                                    <span>JavaScript</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Education & Certifications -->
                    <div class="col-lg-6">
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span class="skill-icon-box"><i class="bi bi-mortarboard-fill"></i></span>
                            <h3 class="h4 fw-bold mb-0">Education &amp; Certifications</h3>
                        </div>

                        <div class="timeline-wrapper">
                            <!-- Edu 1 (Most Recent: 2023) -->
                            <div class="surface-card timeline-card">
                                <span class="timeline-dot"></span>
                                <span class="timeline-date">2023</span>
                                <h4 class="h5 fw-bold mb-1">Enterprise C# &amp; ASP.NET Core Specialization</h4>
                                <p class="text-accent small fw-semibold mb-2">Professional Backend Engineering Credential</p>
                                <ul class="timeline-bullets">
                                    <li>Deep-dive training in <strong>ASP.NET Core Web API</strong>, EF Core, Clean Architecture, and Repository Pattern.</li>
                                    <li>Focused on LINQ optimization, dependency injection, and SQL Server query tuning.</li>
                                </ul>
                                <div class="timeline-tech-row font-mono">
                                    <span>ASP.NET Core</span>
                                    <span>EF Core</span>
                                    <span>Clean Arch</span>
                                    <span>T-SQL</span>
                                </div>
                            </div>

                            <!-- Edu 2 (2021) -->
                            <div class="surface-card timeline-card">
                                <span class="timeline-dot"></span>
                                <span class="timeline-date">2021</span>
                                <h4 class="h5 fw-bold mb-1">Full-Stack PHP &amp; Laravel Mastery</h4>
                                <p class="text-accent small fw-semibold mb-2">Verified Full-Stack Certification</p>
                                <ul class="timeline-bullets">
                                    <li>End-to-end mastery of modern <strong>PHP 8+</strong>, Laravel MVC, Eloquent ORM, and REST API security.</li>
                                    <li>Practical architecture combining MySQL optimization with Bootstrap 5 &amp; jQuery AJAX UI.</li>
                                </ul>
                                <div class="timeline-tech-row font-mono">
                                    <span>Laravel</span>
                                    <span>Eloquent ORM</span>
                                    <span>REST API</span>
                                    <span>MySQL</span>
                                </div>
                            </div>

                            <!-- Edu 3 (2016 - 2020) -->
                            <div class="surface-card timeline-card">
                                <span class="timeline-dot"></span>
                                <span class="timeline-date">2016 — 2020</span>
                                <h4 class="h5 fw-bold mb-1">B.Sc. in Computer Science &amp; Engineering</h4>
                                <p class="text-accent small fw-semibold mb-2">Department of Computer Science • Honours</p>
                                <ul class="timeline-bullets">
                                    <li>Core foundation in Object-Oriented Programming (<strong>C# / Java</strong>), RDBMS, and Software Engineering.</li>
                                    <li>Hands-on coursework in Data Structures, Algorithms, and relational database architecture.</li>
                                </ul>
                                <div class="timeline-tech-row font-mono">
                                    <span>OOP</span>
                                    <span>RDBMS</span>
                                    <span>DSA</span>
                                    <span>Software Eng</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             SECTION 4: FEATURED PORTFOLIO PROJECTS (#projects)
             Direct Live View + Direct GitHub Links (No Filter Bar, No Case Study)
             ================================================================== -->
        <section class="section-padding section-alt" id="projects">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title mb-0">Featured <span class="text-gradient">Engineering Work</span></h2>
                </div>

                <!-- 6 Project Cards Grid with Direct Live View + GitHub Buttons -->
                <div class="row g-4" id="projectsGrid">
                    <!-- Project 1: OmniERP (C# ASP.NET Core) -->
                    <div class="col-lg-4 col-md-6">
                        <div class="surface-card project-card">
                            <div class="project-preview-frame">
                                <div class="browser-bar">
                                    <div class="window-dots">
                                        <span class="window-dot red"></span>
                                        <span class="window-dot yellow"></span>
                                        <span class="window-dot green"></span>
                                    </div>
                                    <span>omnierp-dotnet.app</span>
                                    <span>.NET 8</span>
                                </div>
                                <div class="project-visual-canvas canvas-theme-1">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-primary bg-opacity-25 text-light font-mono">C# ASP.NET Core</span>
                                        <span class="font-mono small text-info"><i class="bi bi-database-check me-1" aria-hidden="true"></i>SQL Server</span>
                                    </div>
                                    <svg class="arch-diagram-svg" viewBox="0 0 340 112" role="img" aria-label="OmniERP architecture: POS and Branch UI to ASP.NET Core 8 Clean Architecture to EF Core and SQL Server">
                                        <defs>
                                            <marker id="arr1" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
                                                <path d="M 0 1 L 10 5 L 0 9 z" fill="#38bdf8"/>
                                            </marker>
                                        </defs>
                                        <!-- Flow lines -->
                                        <line x1="88" y1="54" x2="118" y2="54" stroke="#38bdf8" stroke-width="1.6" stroke-dasharray="4 3" marker-end="url(#arr1)"/>
                                        <line x1="222" y1="42" x2="250" y2="32" stroke="#38bdf8" stroke-width="1.6" marker-end="url(#arr1)"/>
                                        <line x1="222" y1="66" x2="250" y2="78" stroke="#f59e0b" stroke-width="1.6" marker-end="url(#arr1)"/>
                                        <!-- Node 1: POS / Branch -->
                                        <rect x="6" y="34" width="82" height="40" rx="8" fill="rgba(15,23,42,0.82)" stroke="rgba(148,163,184,0.35)"/>
                                        <text x="47" y="51" text-anchor="middle" fill="#f8fafc" font-size="9.5" font-weight="700" font-family="JetBrains Mono, monospace">POS / UI</text>
                                        <text x="47" y="64" text-anchor="middle" fill="#94a3b8" font-size="7.5" font-family="JetBrains Mono, monospace">AJAX Branches</text>
                                        <!-- Node 2 (Focal Amber): .NET 8 Clean Core -->
                                        <rect x="120" y="28" width="102" height="52" rx="9" fill="rgba(245,158,11,0.14)" stroke="#f59e0b" stroke-width="1.4"/>
                                        <text x="171" y="48" text-anchor="middle" fill="#fbbf24" font-size="9.5" font-weight="700" font-family="JetBrains Mono, monospace">.NET 8 MVC</text>
                                        <text x="171" y="61" text-anchor="middle" fill="#e2e8f0" font-size="7.5" font-family="JetBrains Mono, monospace">Clean Arch</text>
                                        <text x="171" y="72" text-anchor="middle" fill="#94a3b8" font-size="7" font-family="JetBrains Mono, monospace">EF Core Repo</text>
                                        <!-- Node 3: SQL Server -->
                                        <rect x="252" y="14" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(56,189,248,0.45)"/>
                                        <text x="293" y="29" text-anchor="middle" fill="#38bdf8" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">SQL Server</text>
                                        <text x="293" y="41" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">T-SQL Indexes</text>
                                        <!-- Node 4: Accounting -->
                                        <rect x="252" y="62" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(74,222,128,0.4)"/>
                                        <text x="293" y="77" text-anchor="middle" fill="#4ade80" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">Stock Ledger</text>
                                        <text x="293" y="89" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">4x Faster Read</text>
                                    </svg>
                                </div>
                            </div>
                            <div class="project-body">
                                <div>
                                    <h3 class="h5 fw-bold mb-2">OmniERP — Enterprise Inventory &amp; POS System</h3>
                                    <p class="text-secondary small mb-0">
                                        Multi-branch inventory, billing, purchase order, and role-based accounting system built with ASP.NET Core 8 MVC, Entity Framework Core, SQL Server, and jQuery AJAX.
                                    </p>
                                    <div class="project-impact-pill font-mono"><i class="bi bi-lightning-charge-fill"></i><span>4× faster inventory queries via T-SQL indexing</span></div>
                                    <div class="project-tag-list">
                                        <span class="project-tech-tag">C#</span>
                                        <span class="project-tech-tag">ASP.NET Core 8</span>
                                        <span class="project-tech-tag">EF Core</span>
                                        <span class="project-tech-tag">SQL Server</span>
                                        <span class="project-tech-tag">Bootstrap 5</span>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="https://example.com/omnierp-demo" target="_blank" rel="noopener noreferrer" class="btn-accent flex-grow-1 py-2">
                                        <i class="bi bi-box-arrow-up-right"></i><span>Live View</span>
                                    </a>
                                    <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="btn-outline-glass flex-grow-1 py-2">
                                        <i class="bi bi-github"></i><span>GitHub</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project 2: LaraMart (PHP Laravel) -->
                    <div class="col-lg-4 col-md-6">
                        <div class="surface-card project-card">
                            <div class="project-preview-frame">
                                <div class="browser-bar">
                                    <div class="window-dots">
                                        <span class="window-dot red"></span>
                                        <span class="window-dot yellow"></span>
                                        <span class="window-dot green"></span>
                                    </div>
                                    <span>laramart-commerce.io</span>
                                    <span>Laravel 11</span>
                                </div>
                                <div class="project-visual-canvas canvas-theme-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-danger bg-opacity-25 text-light font-mono">PHP &amp; Laravel</span>
                                        <span class="font-mono small text-warning"><i class="bi bi-credit-card me-1" aria-hidden="true"></i>Multi-Vendor</span>
                                    </div>
                                    <svg class="arch-diagram-svg" viewBox="0 0 340 112" role="img" aria-label="LaraMart architecture: Storefront to Laravel 11 API and Queue Workers to Stripe, SSLCommerz and MySQL">
                                        <defs>
                                            <marker id="arr2" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
                                                <path d="M 0 1 L 10 5 L 0 9 z" fill="#f59e0b"/>
                                            </marker>
                                        </defs>
                                        <line x1="88" y1="54" x2="118" y2="54" stroke="#f59e0b" stroke-width="1.6" stroke-dasharray="4 3" marker-end="url(#arr2)"/>
                                        <line x1="222" y1="42" x2="250" y2="32" stroke="#f59e0b" stroke-width="1.6" marker-end="url(#arr2)"/>
                                        <line x1="222" y1="66" x2="250" y2="78" stroke="#38bdf8" stroke-width="1.6" marker-end="url(#arr2)"/>
                                        <rect x="6" y="34" width="82" height="40" rx="8" fill="rgba(15,23,42,0.82)" stroke="rgba(148,163,184,0.35)"/>
                                        <text x="47" y="51" text-anchor="middle" fill="#f8fafc" font-size="9.5" font-weight="700" font-family="JetBrains Mono, monospace">Storefront</text>
                                        <text x="47" y="64" text-anchor="middle" fill="#94a3b8" font-size="7.5" font-family="JetBrains Mono, monospace">Cart &amp; Filters</text>
                                        <rect x="120" y="28" width="102" height="52" rx="9" fill="rgba(245,158,11,0.14)" stroke="#f59e0b" stroke-width="1.4"/>
                                        <text x="171" y="48" text-anchor="middle" fill="#fbbf24" font-size="9.5" font-weight="700" font-family="JetBrains Mono, monospace">Laravel 11</text>
                                        <text x="171" y="61" text-anchor="middle" fill="#e2e8f0" font-size="7.5" font-family="JetBrains Mono, monospace">Webhook Queue</text>
                                        <text x="171" y="72" text-anchor="middle" fill="#94a3b8" font-size="7" font-family="JetBrains Mono, monospace">Vendor Payouts</text>
                                        <rect x="252" y="14" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(245,158,11,0.48)"/>
                                        <text x="293" y="29" text-anchor="middle" fill="#fbbf24" font-size="8.6" font-weight="700" font-family="JetBrains Mono, monospace">Stripe / SSL</text>
                                        <text x="293" y="41" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">Idempotent</text>
                                        <rect x="252" y="62" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(56,189,248,0.45)"/>
                                        <text x="293" y="77" text-anchor="middle" fill="#38bdf8" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">MySQL DB</text>
                                        <text x="293" y="89" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">Eloquent ORM</text>
                                    </svg>
                                </div>
                            </div>
                            <div class="project-body">
                                <div>
                                    <h3 class="h5 fw-bold mb-2">LaraMart — Multi-Vendor E-Commerce Platform</h3>
                                    <p class="text-secondary small mb-0">
                                        Complete e-commerce solution with vendor commission payouts, dynamic AJAX cart &amp; filtering, coupon engine, order tracking, and payment gateway webhooks.
                                    </p>
                                    <div class="project-impact-pill font-mono"><i class="bi bi-shield-check"></i><span>Idempotent Stripe &amp; SSLCommerz webhook queue</span></div>
                                    <div class="project-tag-list">
                                        <span class="project-tech-tag">PHP 8.3</span>
                                        <span class="project-tech-tag">Laravel 11</span>
                                        <span class="project-tech-tag">MySQL</span>
                                        <span class="project-tech-tag">jQuery AJAX</span>
                                        <span class="project-tech-tag">Bootstrap 5</span>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="https://example.com/laramart-demo" target="_blank" rel="noopener noreferrer" class="btn-accent flex-grow-1 py-2">
                                        <i class="bi bi-box-arrow-up-right"></i><span>Live View</span>
                                    </a>
                                    <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="btn-outline-glass flex-grow-1 py-2">
                                        <i class="bi bi-github"></i><span>GitHub</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project 3: MediCore HMS (C# ASP.NET Core) -->
                    <div class="col-lg-4 col-md-6">
                        <div class="surface-card project-card">
                            <div class="project-preview-frame">
                                <div class="browser-bar">
                                    <div class="window-dots">
                                        <span class="window-dot red"></span>
                                        <span class="window-dot yellow"></span>
                                        <span class="window-dot green"></span>
                                    </div>
                                    <span>medicore-hms.org</span>
                                    <span>.NET Core</span>
                                </div>
                                <div class="project-visual-canvas canvas-theme-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-info bg-opacity-25 text-light font-mono">ASP.NET Core MVC</span>
                                        <span class="font-mono small text-info"><i class="bi bi-hospital me-1" aria-hidden="true"></i>Healthcare ERP</span>
                                    </div>
                                    <svg class="arch-diagram-svg" viewBox="0 0 340 112" role="img" aria-label="MediCore HMS architecture: Doctor and Staff Portals through .NET Identity RBAC to EMR, Billing and SQL Server">
                                        <defs>
                                            <marker id="arr3" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
                                                <path d="M 0 1 L 10 5 L 0 9 z" fill="#38bdf8"/>
                                            </marker>
                                        </defs>
                                        <line x1="88" y1="54" x2="118" y2="54" stroke="#38bdf8" stroke-width="1.6" stroke-dasharray="4 3" marker-end="url(#arr3)"/>
                                        <line x1="222" y1="42" x2="250" y2="32" stroke="#38bdf8" stroke-width="1.6" marker-end="url(#arr3)"/>
                                        <line x1="222" y1="66" x2="250" y2="78" stroke="#4ade80" stroke-width="1.6" marker-end="url(#arr3)"/>
                                        <rect x="6" y="34" width="82" height="40" rx="8" fill="rgba(15,23,42,0.82)" stroke="rgba(148,163,184,0.35)"/>
                                        <text x="47" y="51" text-anchor="middle" fill="#f8fafc" font-size="9.5" font-weight="700" font-family="JetBrains Mono, monospace">Clinics</text>
                                        <text x="47" y="64" text-anchor="middle" fill="#94a3b8" font-size="7.5" font-family="JetBrains Mono, monospace">Doctor / Nurse</text>
                                        <rect x="120" y="28" width="102" height="52" rx="9" fill="rgba(245,158,11,0.14)" stroke="#f59e0b" stroke-width="1.4"/>
                                        <text x="171" y="48" text-anchor="middle" fill="#fbbf24" font-size="9.2" font-weight="700" font-family="JetBrains Mono, monospace">Identity RBAC</text>
                                        <text x="171" y="61" text-anchor="middle" fill="#e2e8f0" font-size="7.5" font-family="JetBrains Mono, monospace">Role Guard</text>
                                        <text x="171" y="72" text-anchor="middle" fill="#94a3b8" font-size="7" font-family="JetBrains Mono, monospace">Audit Trail</text>
                                        <rect x="252" y="14" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(56,189,248,0.45)"/>
                                        <text x="293" y="29" text-anchor="middle" fill="#38bdf8" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">EMR &amp; Lab</text>
                                        <text x="293" y="41" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">PDF Rx Engine</text>
                                        <rect x="252" y="62" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(74,222,128,0.4)"/>
                                        <text x="293" y="77" text-anchor="middle" fill="#4ade80" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">SQL Server</text>
                                        <text x="293" y="89" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">Patient Vault</text>
                                    </svg>
                                </div>
                            </div>
                            <div class="project-body">
                                <div>
                                    <h3 class="h5 fw-bold mb-2">MediCore — Hospital &amp; Clinic Management System</h3>
                                    <p class="text-secondary small mb-0">
                                        End-to-end hospital portal managing doctor schedules, patient EMR records, pharmacy billing, and PDF prescription generation with ASP.NET Core &amp; SQL Server.
                                    </p>
                                    <div class="project-impact-pill font-mono"><i class="bi bi-lock-fill"></i><span>Role-scoped .NET Identity RBAC &amp; audit logs</span></div>
                                    <div class="project-tag-list">
                                        <span class="project-tech-tag">C#</span>
                                        <span class="project-tech-tag">ASP.NET Core MVC</span>
                                        <span class="project-tech-tag">SQL Server</span>
                                        <span class="project-tech-tag">Bootstrap 5</span>
                                        <span class="project-tech-tag">jQuery</span>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="https://example.com/medicore-demo" target="_blank" rel="noopener noreferrer" class="btn-accent flex-grow-1 py-2">
                                        <i class="bi bi-box-arrow-up-right"></i><span>Live View</span>
                                    </a>
                                    <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="btn-outline-glass flex-grow-1 py-2">
                                        <i class="bi bi-github"></i><span>GitHub</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project 4: WorkForce Pro HRM (PHP Laravel) -->
                    <div class="col-lg-4 col-md-6">
                        <div class="surface-card project-card">
                            <div class="project-preview-frame">
                                <div class="browser-bar">
                                    <div class="window-dots">
                                        <span class="window-dot red"></span>
                                        <span class="window-dot yellow"></span>
                                        <span class="window-dot green"></span>
                                    </div>
                                    <span>workforce-hrm.app</span>
                                    <span>Laravel</span>
                                </div>
                                <div class="project-visual-canvas canvas-theme-5">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-secondary bg-opacity-50 text-light font-mono">PHP Laravel</span>
                                        <span class="font-mono small text-light"><i class="bi bi-people-fill me-1" aria-hidden="true"></i>HR &amp; Payroll</span>
                                    </div>
                                    <svg class="arch-diagram-svg" viewBox="0 0 340 112" role="img" aria-label="WorkForce Pro architecture: Biometric Logs to Laravel Batch Payroll Engine to PDF Payslips and MySQL">
                                        <defs>
                                            <marker id="arr4" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
                                                <path d="M 0 1 L 10 5 L 0 9 z" fill="#a5b4fc"/>
                                            </marker>
                                        </defs>
                                        <line x1="88" y1="54" x2="118" y2="54" stroke="#a5b4fc" stroke-width="1.6" stroke-dasharray="4 3" marker-end="url(#arr4)"/>
                                        <line x1="222" y1="42" x2="250" y2="32" stroke="#f59e0b" stroke-width="1.6" marker-end="url(#arr4)"/>
                                        <line x1="222" y1="66" x2="250" y2="78" stroke="#38bdf8" stroke-width="1.6" marker-end="url(#arr4)"/>
                                        <rect x="6" y="34" width="82" height="40" rx="8" fill="rgba(15,23,42,0.82)" stroke="rgba(148,163,184,0.35)"/>
                                        <text x="47" y="51" text-anchor="middle" fill="#f8fafc" font-size="9.2" font-weight="700" font-family="JetBrains Mono, monospace">Biometric</text>
                                        <text x="47" y="64" text-anchor="middle" fill="#94a3b8" font-size="7.5" font-family="JetBrains Mono, monospace">Attendance Log</text>
                                        <rect x="120" y="28" width="102" height="52" rx="9" fill="rgba(245,158,11,0.14)" stroke="#f59e0b" stroke-width="1.4"/>
                                        <text x="171" y="48" text-anchor="middle" fill="#fbbf24" font-size="9.2" font-weight="700" font-family="JetBrains Mono, monospace">Payroll Batch</text>
                                        <text x="171" y="61" text-anchor="middle" fill="#e2e8f0" font-size="7.5" font-family="JetBrains Mono, monospace">500+ Staff</text>
                                        <text x="171" y="72" text-anchor="middle" fill="#94a3b8" font-size="7" font-family="JetBrains Mono, monospace">Leave &amp; Tax</text>
                                        <rect x="252" y="14" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(165,180,252,0.45)"/>
                                        <text x="293" y="29" text-anchor="middle" fill="#a5b4fc" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">PDF Payslips</text>
                                        <text x="293" y="41" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">Async Export</text>
                                        <rect x="252" y="62" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(56,189,248,0.45)"/>
                                        <text x="293" y="77" text-anchor="middle" fill="#38bdf8" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">MySQL + UI</text>
                                        <text x="293" y="89" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">AJAX Reports</text>
                                    </svg>
                                </div>
                            </div>
                            <div class="project-body">
                                <div>
                                    <h3 class="h5 fw-bold mb-2">WorkForce Pro — HRM, Attendance &amp; Payroll</h3>
                                    <p class="text-secondary small mb-0">
                                        Human resource management system featuring biometric attendance logs, leave approval workflows, automated monthly salary calculation, and PDF payslips.
                                    </p>
                                    <div class="project-impact-pill font-mono"><i class="bi bi-cpu-fill"></i><span>Batch payroll engine for 500+ staff records</span></div>
                                    <div class="project-tag-list">
                                        <span class="project-tech-tag">PHP 8+</span>
                                        <span class="project-tech-tag">Laravel</span>
                                        <span class="project-tech-tag">MySQL</span>
                                        <span class="project-tech-tag">DataTables</span>
                                        <span class="project-tech-tag">Bootstrap 5</span>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="https://example.com/workforce-demo" target="_blank" rel="noopener noreferrer" class="btn-accent flex-grow-1 py-2">
                                        <i class="bi bi-box-arrow-up-right"></i><span>Live View</span>
                                    </a>
                                    <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="btn-outline-glass flex-grow-1 py-2">
                                        <i class="bi bi-github"></i><span>GitHub</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project 5: PayPulse REST API Engine (C# ASP.NET Core Web API) -->
                    <div class="col-lg-4 col-md-6">
                        <div class="surface-card project-card">
                            <div class="project-preview-frame">
                                <div class="browser-bar">
                                    <div class="window-dots">
                                        <span class="window-dot red"></span>
                                        <span class="window-dot yellow"></span>
                                        <span class="window-dot green"></span>
                                    </div>
                                    <span>api.paypulse-fintech.io</span>
                                    <span>Web API</span>
                                </div>
                                <div class="project-visual-canvas canvas-theme-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-success bg-opacity-25 text-light font-mono">.NET 8 Web API</span>
                                        <span class="font-mono small text-success"><i class="bi bi-shield-lock-fill me-1" aria-hidden="true"></i>JWT + OAuth2</span>
                                    </div>
                                    <svg class="arch-diagram-svg" viewBox="0 0 340 112" role="img" aria-label="PayPulse architecture: JWT Client through .NET 8 CQRS and MediatR to Redis Cache and PostgreSQL ACID Ledger">
                                        <defs>
                                            <marker id="arr5" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
                                                <path d="M 0 1 L 10 5 L 0 9 z" fill="#4ade80"/>
                                            </marker>
                                        </defs>
                                        <line x1="88" y1="54" x2="118" y2="54" stroke="#4ade80" stroke-width="1.6" stroke-dasharray="4 3" marker-end="url(#arr5)"/>
                                        <line x1="222" y1="42" x2="250" y2="32" stroke="#f59e0b" stroke-width="1.6" marker-end="url(#arr5)"/>
                                        <line x1="222" y1="66" x2="250" y2="78" stroke="#4ade80" stroke-width="1.6" marker-end="url(#arr5)"/>
                                        <rect x="6" y="34" width="82" height="40" rx="8" fill="rgba(15,23,42,0.82)" stroke="rgba(148,163,184,0.35)"/>
                                        <text x="47" y="51" text-anchor="middle" fill="#f8fafc" font-size="9.5" font-weight="700" font-family="JetBrains Mono, monospace">REST + JWT</text>
                                        <text x="47" y="64" text-anchor="middle" fill="#94a3b8" font-size="7.5" font-family="JetBrains Mono, monospace">Rate Limiter</text>
                                        <rect x="120" y="28" width="102" height="52" rx="9" fill="rgba(245,158,11,0.14)" stroke="#f59e0b" stroke-width="1.4"/>
                                        <text x="171" y="48" text-anchor="middle" fill="#fbbf24" font-size="9.2" font-weight="700" font-family="JetBrains Mono, monospace">CQRS / MediatR</text>
                                        <text x="171" y="61" text-anchor="middle" fill="#e2e8f0" font-size="7.5" font-family="JetBrains Mono, monospace">.NET 8 API</text>
                                        <text x="171" y="72" text-anchor="middle" fill="#94a3b8" font-size="7" font-family="JetBrains Mono, monospace">OpenAPI 3.1</text>
                                        <rect x="252" y="14" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(74,222,128,0.45)"/>
                                        <text x="293" y="29" text-anchor="middle" fill="#4ade80" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">Redis Cache</text>
                                        <text x="293" y="41" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">&lt; 40ms p95</text>
                                        <rect x="252" y="62" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(56,189,248,0.45)"/>
                                        <text x="293" y="77" text-anchor="middle" fill="#38bdf8" font-size="8.8" font-weight="700" font-family="JetBrains Mono, monospace">PostgreSQL</text>
                                        <text x="293" y="89" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">ACID Ledger</text>
                                    </svg>
                                </div>
                            </div>
                            <div class="project-body">
                                <div>
                                    <h3 class="h5 fw-bold mb-2">PayPulse — FinTech Wallet &amp; Billing Web API</h3>
                                    <p class="text-secondary small mb-0">
                                        High-concurrency RESTful API backend for digital wallets, recurring subscriptions, ACID ledger transactions, JWT refresh tokens, and rate limiting.
                                    </p>
                                    <div class="project-impact-pill font-mono"><i class="bi bi-speedometer2"></i><span>Sub-40ms p95 API latency with Redis caching</span></div>
                                    <div class="project-tag-list">
                                        <span class="project-tech-tag">C#</span>
                                        <span class="project-tech-tag">ASP.NET Core API</span>
                                        <span class="project-tech-tag">PostgreSQL</span>
                                        <span class="project-tech-tag">Redis</span>
                                        <span class="project-tech-tag">Swagger</span>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="https://example.com/paypulse-swagger" target="_blank" rel="noopener noreferrer" class="btn-accent flex-grow-1 py-2">
                                        <i class="bi bi-box-arrow-up-right"></i><span>Live View</span>
                                    </a>
                                    <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="btn-outline-glass flex-grow-1 py-2">
                                        <i class="bi bi-github"></i><span>GitHub</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Project 6: TrackFlow Logistics (PHP Laravel) -->
                    <div class="col-lg-4 col-md-6">
                        <div class="surface-card project-card">
                            <div class="project-preview-frame">
                                <div class="browser-bar">
                                    <div class="window-dots">
                                        <span class="window-dot red"></span>
                                        <span class="window-dot yellow"></span>
                                        <span class="window-dot green"></span>
                                    </div>
                                    <span>trackflow-courier.com</span>
                                    <span>Laravel API</span>
                                </div>
                                <div class="project-visual-canvas canvas-theme-6">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-warning bg-opacity-25 text-light font-mono">Laravel Full-Stack</span>
                                        <span class="font-mono small text-warning"><i class="bi bi-truck me-1" aria-hidden="true"></i>Courier &amp; Fleet</span>
                                    </div>
                                    <svg class="arch-diagram-svg" viewBox="0 0 340 112" role="img" aria-label="TrackFlow architecture: Merchant and Rider apps to Laravel Hub Router to Live Parcel Tracking and COD Settlement">
                                        <defs>
                                            <marker id="arr6" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="5" markerHeight="5" orient="auto-start-reverse">
                                                <path d="M 0 1 L 10 5 L 0 9 z" fill="#fbbf24"/>
                                            </marker>
                                        </defs>
                                        <line x1="88" y1="54" x2="118" y2="54" stroke="#fbbf24" stroke-width="1.6" stroke-dasharray="4 3" marker-end="url(#arr6)"/>
                                        <line x1="222" y1="42" x2="250" y2="32" stroke="#4ade80" stroke-width="1.6" marker-end="url(#arr6)"/>
                                        <line x1="222" y1="66" x2="250" y2="78" stroke="#fbbf24" stroke-width="1.6" marker-end="url(#arr6)"/>
                                        <rect x="6" y="34" width="82" height="40" rx="8" fill="rgba(15,23,42,0.82)" stroke="rgba(148,163,184,0.35)"/>
                                        <text x="47" y="51" text-anchor="middle" fill="#f8fafc" font-size="9.2" font-weight="700" font-family="JetBrains Mono, monospace">Portals</text>
                                        <text x="47" y="64" text-anchor="middle" fill="#94a3b8" font-size="7.5" font-family="JetBrains Mono, monospace">Merchant+Rider</text>
                                        <rect x="120" y="28" width="102" height="52" rx="9" fill="rgba(245,158,11,0.14)" stroke="#f59e0b" stroke-width="1.4"/>
                                        <text x="171" y="48" text-anchor="middle" fill="#fbbf24" font-size="9.2" font-weight="700" font-family="JetBrains Mono, monospace">Hub Router</text>
                                        <text x="171" y="61" text-anchor="middle" fill="#e2e8f0" font-size="7.5" font-family="JetBrains Mono, monospace">Laravel API</text>
                                        <text x="171" y="72" text-anchor="middle" fill="#94a3b8" font-size="7" font-family="JetBrains Mono, monospace">Dispatch State</text>
                                        <rect x="252" y="14" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(74,222,128,0.45)"/>
                                        <text x="293" y="29" text-anchor="middle" fill="#4ade80" font-size="8.6" font-weight="700" font-family="JetBrains Mono, monospace">Live Tracking</text>
                                        <text x="293" y="41" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">Parcel Events</text>
                                        <rect x="252" y="62" width="82" height="34" rx="7" fill="rgba(15,23,42,0.85)" stroke="rgba(245,158,11,0.45)"/>
                                        <text x="293" y="77" text-anchor="middle" fill="#fbbf24" font-size="8.6" font-weight="700" font-family="JetBrains Mono, monospace">COD Ledger</text>
                                        <text x="293" y="89" text-anchor="middle" fill="#94a3b8" font-size="7.2" font-family="JetBrains Mono, monospace">MySQL Sync</text>
                                    </svg>
                                </div>
                            </div>
                            <div class="project-body">
                                <div>
                                    <h3 class="h5 fw-bold mb-2">TrackFlow — Courier &amp; Parcel Tracking System</h3>
                                    <p class="text-secondary small mb-0">
                                        Merchant parcel booking, automated COD settlement, hub routing, and real-time shipment status tracking portal built with Laravel, MySQL, and Bootstrap 5.
                                    </p>
                                    <div class="project-impact-pill font-mono"><i class="bi bi-diagram-3-fill"></i><span>Real-time hub routing &amp; COD reconciliation</span></div>
                                    <div class="project-tag-list">
                                        <span class="project-tech-tag">PHP</span>
                                        <span class="project-tech-tag">Laravel</span>
                                        <span class="project-tech-tag">REST API</span>
                                        <span class="project-tech-tag">MySQL</span>
                                        <span class="project-tech-tag">JavaScript</span>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="https://example.com/trackflow-demo" target="_blank" rel="noopener noreferrer" class="btn-accent flex-grow-1 py-2">
                                        <i class="bi bi-box-arrow-up-right"></i><span>Live View</span>
                                    </a>
                                    <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="btn-outline-glass flex-grow-1 py-2">
                                        <i class="bi bi-github"></i><span>GitHub</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             SECTION 5: REVIEWS & RECOMMENDATIONS (#testimonials)
             ================================================================== -->
        <section class="section-padding" id="testimonials">
            <div class="container">
                <div class="text-center mb-5">
                    <span class="section-tag"><i class="bi bi-chat-heart-fill"></i> Endorsements</span>
                    <h2 class="section-title">What Engineering Leads &amp; <span class="text-gradient">Clients Say</span></h2>
                    <p class="section-subtitle mx-auto">
                        Feedback from CTOs, engineering managers, and clients on my backend and full-stack work.
                    </p>
                </div>

                <div class="row g-4">
                    <!-- Testimonial 1 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="surface-card testimonial-card">
                            <i class="bi bi-quote testimonial-quote-bg" aria-hidden="true"></i>
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="rating-stars" role="img" aria-label="Rated 5 out of 5 stars">
                                        <i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i>
                                    </div>
                                    <span class="badge bg-secondary bg-opacity-25 text-accent font-mono">C# ASP.NET Core</span>
                                </div>
                                <p class="text-secondary mb-4">
                                    "The project was thoughtfully architected, carefully optimized, and delivered with excellent attention to detail."
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary border-opacity-25">
                                <span class="client-avatar" aria-hidden="true">MR</span>
                                <div>
                                    <h3 class="h6 fw-bold mb-0">Marcus Reynolds</h3>
                                    <span class="small text-muted">CTO, OmniERP Solutions (USA)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="col-lg-4 col-md-6">
                        <div class="surface-card testimonial-card">
                            <i class="bi bi-quote testimonial-quote-bg" aria-hidden="true"></i>
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="rating-stars" role="img" aria-label="Rated 5 out of 5 stars">
                                        <i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i>
                                    </div>
                                    <span class="badge bg-secondary bg-opacity-25 text-accent font-mono">PHP &amp; Laravel</span>
                                </div>
                                <p class="text-secondary mb-4">
                                    "An outstanding Laravel engineer! He built our multi-vendor platform, payment webhooks, and responsive Bootstrap 5 admin panel with zero bugs and crystal-clear documentation."
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary border-opacity-25">
                                <span class="client-avatar" aria-hidden="true">SL</span>
                                <div>
                                    <h3 class="h6 fw-bold mb-0">Sophia Lindqvist</h3>
                                    <span class="small text-muted">Product Director, LaraMart (Sweden)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="col-lg-4 col-md-12">
                        <div class="surface-card testimonial-card">
                            <i class="bi bi-quote testimonial-quote-bg" aria-hidden="true"></i>
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="rating-stars" role="img" aria-label="Rated 5 out of 5 stars">
                                        <i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i><i class="bi bi-star-fill" aria-hidden="true"></i>
                                    </div>
                                    <span class="badge bg-secondary bg-opacity-25 text-accent font-mono">Full-Stack ERP</span>
                                </div>
                                <p class="text-secondary mb-4">
                                    "Rarely do you find a developer equally strong in complex backend logic (.NET &amp; Laravel) and clean Bootstrap/jQuery frontend execution. Highly recommended for any engineering team."
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-3 pt-3 border-top border-secondary border-opacity-25">
                                <span class="client-avatar" aria-hidden="true">DK</span>
                                <div>
                                    <h3 class="h6 fw-bold mb-0">David Kowalski</h3>
                                    <span class="small text-muted">Engineering Lead, MediCore Group (UK)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==================================================================
             SECTION 6: DIRECT CONTACT & HIRING SECTION (#contact)
             Designed for Recruiters, Hiring Managers, Clients & Direct Messages
             ================================================================== -->
        <section class="section-padding section-alt" id="contact">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="section-title contact-header-title mb-0">Get In <span class="text-gradient">Touch</span></h2>
                </div>

                <div class="contact-compact-grid">
                    <!-- Left Column: Ubuntu Bash Terminal Contact Window -->
                    <div class="contact-bash-col">
                        <div class="ubuntu-terminal-card">
                            <!-- Ubuntu Terminal Header Bar -->
                            <div class="ubuntu-terminal-header font-mono">
                                <div class="ubuntu-window-dots">
                                    <span class="u-dot u-close"></span>
                                    <span class="u-dot u-min"></span>
                                    <span class="u-dot u-max"></span>
                                </div>
                                <div class="ubuntu-terminal-title">
                                    <i class="bi bi-terminal-fill me-1 text-accent"></i>eqramul@portfolio: ~/contact
                                </div>
                                <div class="ubuntu-terminal-tag">bash</div>
                            </div>

                            <!-- Ubuntu Bash Body -->
                            <div class="ubuntu-terminal-body font-mono">
                                <div class="ubuntu-cmd-list">
                                    <!-- Command 1: Email -->
                                    <div class="ubuntu-cmd-block">
                                        <div class="ubuntu-prompt-line">
                                            <span class="u-user">eqramul@portfolio</span><span class="u-colon">:</span><span class="u-path">~/contact</span><span class="u-dollar">$</span>
                                            <span class="u-cmd">echo $EMAIL</span>
                                        </div>
                                        <div class="ubuntu-output-line">
                                            <a href="mailto:contact@eqramul.dev" class="u-link">
                                                <i class="bi bi-envelope-at-fill text-accent" aria-hidden="true"></i>
                                                <span>contact@eqramul.dev</span>
                                            </a>
                                            <button type="button" class="u-action-btn copy-email-btn" data-email="contact@eqramul.dev" title="Copy Email" aria-label="Copy email address">
                                                <i class="bi bi-copy" aria-hidden="true"></i><span>copy</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Command 2: Mobile / WhatsApp -->
                                    <div class="ubuntu-cmd-block">
                                        <div class="ubuntu-prompt-line">
                                            <span class="u-user">eqramul@portfolio</span><span class="u-colon">:</span><span class="u-path">~/contact</span><span class="u-dollar">$</span>
                                            <span class="u-cmd">cat mobile.txt</span>
                                        </div>
                                        <div class="ubuntu-output-line">
                                            <a href="https://wa.me/8801700000000" target="_blank" rel="noopener noreferrer" class="u-link">
                                                <i class="bi bi-whatsapp text-success" aria-hidden="true"></i>
                                                <span>+880 1700-000000</span>
                                            </a>
                                            <a href="https://wa.me/8801700000000" target="_blank" rel="noopener noreferrer" class="u-action-btn" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
                                                <i class="bi bi-arrow-up-right" aria-hidden="true"></i><span>chat</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Command 3: GitHub -->
                                    <div class="ubuntu-cmd-block">
                                        <div class="ubuntu-prompt-line">
                                            <span class="u-user">eqramul@portfolio</span><span class="u-colon">:</span><span class="u-path">~/contact</span><span class="u-dollar">$</span>
                                            <span class="u-cmd">git remote get-url origin</span>
                                        </div>
                                        <div class="ubuntu-output-line">
                                            <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="u-link">
                                                <i class="bi bi-github text-accent" aria-hidden="true"></i>
                                                <span>github.com/Eqramul8</span>
                                            </a>
                                            <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="u-action-btn" title="Open GitHub" aria-label="Open GitHub profile">
                                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span>open</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Command 4: LinkedIn -->
                                    <div class="ubuntu-cmd-block">
                                        <div class="ubuntu-prompt-line">
                                            <span class="u-user">eqramul@portfolio</span><span class="u-colon">:</span><span class="u-path">~/contact</span><span class="u-dollar">$</span>
                                            <span class="u-cmd">xdg-open linkedin.url</span>
                                        </div>
                                        <div class="ubuntu-output-line">
                                            <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="u-link">
                                                <i class="bi bi-linkedin text-info" aria-hidden="true"></i>
                                                <span>github.com/Eqramul8</span>
                                            </a>
                                            <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="u-action-btn" title="Open GitHub" aria-label="Open GitHub profile">
                                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i><span>open</span>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Command 5: Address / Location -->
                                    <div class="ubuntu-cmd-block">
                                        <div class="ubuntu-prompt-line">
                                            <span class="u-user">eqramul@portfolio</span><span class="u-colon">:</span><span class="u-path">~/contact</span><span class="u-dollar">$</span>
                                            <span class="u-cmd">pwd --location</span>
                                        </div>
                                        <div class="ubuntu-output-line">
                                            <span class="u-text-val">
                                                <i class="bi bi-geo-alt-fill text-danger" aria-hidden="true"></i>
                                                <span>Dhaka, Bangladesh (UTC+6)</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Direct Message Form (Premium Glass Studio Card) -->
                    <div class="contact-form-col" id="leaveMessageCard">
                        <div class="surface-card contact-form-card">
                            <div class="contact-form-header">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="contact-form-icon"><i class="bi bi-envelope-paper-fill"></i></span>
                                    <h3 class="h5 fw-bold mb-0">Leave a message</h3>
                                </div>
                                <span class="contact-endpoint-pill font-mono">Direct Email</span>
                            </div>

                            <form id="portfolioContactForm" novalidate>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="contactName" class="contact-field-label">
                                            <i class="bi bi-person" aria-hidden="true"></i>
                                            <span>Your Name <span class="text-accent" aria-hidden="true">*</span></span>
                                        </label>
                                        <input type="text" class="form-control custom-form-control" id="contactName" autocomplete="name" maxlength="100" aria-required="true" aria-invalid="false" aria-describedby="contactNameError" required>
                                        <div class="invalid-feedback" id="contactNameError">Please enter your name.</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="contactEmail" class="contact-field-label">
                                            <i class="bi bi-envelope" aria-hidden="true"></i>
                                            <span>Your Email Address <span class="text-accent" aria-hidden="true">*</span></span>
                                        </label>
                                        <input type="email" class="form-control custom-form-control" id="contactEmail" autocomplete="email" maxlength="160" aria-required="true" aria-invalid="false" aria-describedby="contactEmailError" required>
                                        <div class="invalid-feedback" id="contactEmailError">Please enter a valid email address.</div>
                                    </div>

                                    <div class="col-12">
                                        <label for="contactSubject" class="contact-field-label">
                                            <i class="bi bi-tag" aria-hidden="true"></i>
                                            <span>Subject</span>
                                        </label>
                                        <input type="text" class="form-control custom-form-control" id="contactSubject" maxlength="140">
                                    </div>

                                    <div class="col-12">
                                        <label for="contactMessage" class="contact-field-label">
                                            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                                            <span>Your Message <span class="text-accent" aria-hidden="true">*</span></span>
                                        </label>
                                        <textarea class="form-control custom-form-control" id="contactMessage" rows="3" maxlength="2000" aria-required="true" aria-invalid="false" aria-describedby="contactMessageError" required></textarea>
                                        <div class="invalid-feedback" id="contactMessageError">Please write a message before sending.</div>
                                    </div>

                                    <div class="col-12 pt-1">
                                        <button type="submit" class="btn-accent contact-submit-btn w-100" id="contactSubmitBtn">
                                            <i class="bi bi-send-fill" aria-hidden="true"></i>
                                            <span>Prepare Email Message</span>
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- Honest Static-Mode Email Ready Panel (Preserves Draft + Mailto + Copy) -->
                            <div id="contactSuccessPreview" class="contact-ready-panel mt-3 p-3 rounded d-none" role="status" aria-live="polite">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <strong class="contact-ready-title"><i class="bi bi-envelope-check-fill me-2" aria-hidden="true"></i>Message Ready to Send</strong>
                                    <span class="contact-ready-badge font-mono">Email Draft</span>
                                </div>
                                <p class="small text-secondary mb-3" id="contactSuccessSummary"></p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="mailto:contact@eqramul.dev" class="btn-accent py-2 px-3 small" id="contactMailtoLink">
                                        <i class="bi bi-envelope-open-fill" aria-hidden="true"></i>
                                        <span>Open in Email App</span>
                                    </a>
                                    <button type="button" class="btn-outline-glass py-2 px-3 small" id="contactCopyMsgBtn">
                                        <i class="bi bi-clipboard" aria-hidden="true"></i>
                                        <span>Copy Message</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- ======================================================================
         NAVIGATION BAR 4 (PART B): ASHIK.IE STYLE 3-COLUMN FOOTER
         ====================================================================== -->
    <footer class="site-footer ashik-footer">
        <div class="container">
            <div class="row g-4 ashik-footer-grid">
                <!-- Col 1: Brand, Tagline & Social Icon Boxes -->
                <div class="col-md-4">
                    <div class="ashik-footer-col ashik-footer-brand-col">
                        <h3 class="ashik-footer-brand">
                            <a href="#home" class="footer-brand-link">
                                <span class="brand-logo-mark footer-logo-mark" aria-hidden="true"><i class="bi bi-terminal-fill"></i></span>
                                <span>Eqramul<span class="brand-dot">.dev</span></span>
                            </a>
                        </h3>
                        <p class="ashik-footer-bio">
                            Backend &amp; Full-Stack Software Engineer building reliable web applications, REST APIs, and optimized SQL databases with PHP Laravel and C# ASP.NET Core.
                        </p>
                        <div class="ashik-footer-socials">
                            <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="ashik-social-box" aria-label="GitHub">
                                <i class="bi bi-github" aria-hidden="true"></i>
                            </a>
                            <a href="https://github.com/Eqramul8" target="_blank" rel="noopener noreferrer" class="ashik-social-box" aria-label="GitHub">
                                <i class="bi bi-linkedin" aria-hidden="true"></i>
                            </a>
                            <a href="mailto:contact@eqramul.dev" class="ashik-social-box" aria-label="Email">
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div class="col-md-4">
                    <div class="ashik-footer-col ashik-footer-links-col">
                        <h4 class="ashik-footer-heading">Quick Links</h4>
                        <ul class="ashik-footer-links">
                            <li><a href="#home">Home</a></li>
                            <li><a href="#skills">Skills</a></li>
                            <li><a href="#resume">Experience</a></li>
                            <li><a href="#projects">Projects</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Col 3: Get In Touch (Clean, no duplicate button) -->
                <div class="col-md-4">
                    <div class="ashik-footer-col ashik-footer-contact-col">
                        <h4 class="ashik-footer-heading">Get In Touch</h4>
                        <div class="ashik-footer-contact-info">
                            <p><i class="bi bi-geo-alt-fill text-accent" aria-hidden="true"></i><span>Eqramul Hasan Tomal</span></p>
                            <p><a href="mailto:contact@eqramul.dev"><i class="bi bi-envelope-fill text-accent" aria-hidden="true"></i><span>contact@eqramul.dev</span></a></p>
                            <p><a href="https://github.com/Eqramul8"><i class="bi bi-github text-accent" aria-hidden="true"></i><span>github.com/Eqramul8</span></a></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Divider & Copyright Bar -->
            <div class="ashik-footer-bottom">
                <p class="ashik-footer-copy mb-0">
                    &copy; <span id="currentYear">2026</span> Eqramul Hasan Tomal. All rights reserved.
                </p>
                <p class="ashik-footer-made mb-0">
                    <i class="bi bi-code-slash text-accent me-1" aria-hidden="true"></i> Crafted with clean code &amp; precision
                </p>
            </div>
        </div>
    </footer>

    <!-- Developer Command Palette Modal (Ctrl+K / ⌘K) -->
    <div class="cmd-palette-backdrop" id="cmdPaletteBackdrop" aria-hidden="true">
        <div class="cmd-palette-modal" id="cmdPaletteModal" role="dialog" aria-modal="true" aria-label="Quick Command Palette">
            <div class="cmd-palette-search-bar font-mono">
                <i class="bi bi-terminal text-accent" aria-hidden="true"></i>
                <input type="text" id="cmdPaletteInput" role="combobox" aria-label="Search commands" aria-autocomplete="list" aria-expanded="false" aria-controls="cmdPaletteList" placeholder="Type a command or search (e.g. projects, light, resume)..." autocomplete="off" spellcheck="false">
                <kbd class="cmd-kbd">ESC</kbd>
            </div>
            <div class="cmd-palette-list" id="cmdPaletteList" role="listbox" aria-label="Available commands"></div>
            <div class="cmd-palette-footer font-mono">
                <span><kbd>↑</kbd><kbd>↓</kbd> navigate</span>
                <span><kbd>↵</kbd> run</span>
                <span><kbd>ESC</kbd> close</span>
            </div>
        </div>
    </div>

    <!-- Floating Back-to-Top Button -->
    <button type="button" class="back-to-top-btn" id="backToTopBtn" title="Back to Top" aria-label="Back to Top">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <!-- Global Toast Notification -->
    <div class="toast-notification" id="globalToast" role="status" aria-live="polite">
        <i class="bi bi-check-circle-fill text-accent fs-5" id="globalToastIcon" aria-hidden="true"></i>
        <div>
            <strong class="d-block small" id="globalToastTitle">Notification</strong>
            <span class="small text-secondary" id="globalToastMsg">Action completed!</span>
        </div>
    </div>

    <!-- jQuery 3.7.1 CDN (deferred to avoid blocking HTML parsing / FCP) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous" defer></script>
    <!-- Bootstrap 5.3.3 Bundle JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous" defer></script>
    <!-- Main Portfolio Script (jQuery + ES6) -->
    <script src="{{ asset('assets/js/main.js') }}" defer></script>
</body>
</html>
