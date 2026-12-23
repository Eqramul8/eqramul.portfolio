/* ==========================================================================
   YEASIN.DEV — Backend & Full-Stack Portfolio Engine (jQuery 3.7 + ES6)
   Focus: PHP & Laravel • C# & ASP.NET Core • Multi-Theme & Live Color Engine
   ========================================================================== */

$(function () {
    'use strict';

    /* ----------------------------------------------------------------------
       1. ACCESSIBLE 2-THEME ENGINE (Obsidian Dark & Daylight Clean — WCAG AA)
       ---------------------------------------------------------------------- */
    const THEME_ORDER = ['dark', 'light'];
    const THEME_ICONS = {
        dark: 'bi-moon-stars-fill',
        light: 'bi-sun-fill'
    };
    const THEME_NAMES = {
        dark: 'Obsidian Dark',
        light: 'Daylight Clean'
    };

    function applySurfaceTheme(themeKey, showNotification = false) {
        if (!THEME_ORDER.includes(themeKey)) {
            themeKey = 'dark';
        }
        $('html').attr('data-theme', themeKey);
        try {
            localStorage.setItem('eqramul_portfolio_theme', themeKey);
        } catch (e) {}

        // Update Quick Toggle Icon & ARIA state in Navbar
        const iconClass = THEME_ICONS[themeKey] || 'bi-moon-stars-fill';
        const nextTheme = themeKey === 'dark' ? 'Daylight Clean' : 'Obsidian Dark';
        $('#quickThemeIcon').attr('class', `bi ${iconClass}`);
        $('#quickThemeToggleBtn')
            .attr('aria-pressed', String(themeKey === 'light'))
            .attr('aria-label', `Switch to ${nextTheme} mode`)
            .attr('title', `Switch to ${nextTheme} mode`);

        // Update Active Buttons in Mobile Drawer
        $('[data-set-theme]').removeClass('active').attr('aria-pressed', 'false');
        $(`[data-set-theme="${themeKey}"]`).addClass('active').attr('aria-pressed', 'true');

        if (showNotification) {
            showToast('Theme Updated', `Switched to ${THEME_NAMES[themeKey]} mode`, iconClass);
        }
    }

    // Boot theme safely from pre-paint html attribute or localStorage
    let savedTheme = null;
    try {
        savedTheme = localStorage.getItem('eqramul_portfolio_theme');
    } catch (e) {}
    const initialTheme = $('html').attr('data-theme') || savedTheme || 'dark';
    applySurfaceTheme(initialTheme, false);

    // Event: Click Surface Theme Button (Mobile Drawer)
    $(document).on('click', '[data-set-theme]', function () {
        const selectedTheme = $(this).data('set-theme');
        applySurfaceTheme(selectedTheme, true);
    });

    // Event: Quick Dark / Light Toggle Button in Top Navbar
    $('#quickThemeToggleBtn').on('click', function () {
        const currentTheme = $('html').attr('data-theme') || 'dark';
        const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
        applySurfaceTheme(nextTheme, true);
    });

    /* ----------------------------------------------------------------------
       2. HERO ROLE TYPEWRITER (ZERO-CLS) & BACKEND IDE (Developer.cs | Engineer.php | QueryTuning.sql)
       ---------------------------------------------------------------------- */
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Track Hero viewport visibility once (shared by Role Typewriter & 3D Tilt/Spotlight)
    const heroSectionEl = document.getElementById('home');
    let isHeroVisible = true;
    const heroVisibilityCallbacks = [];

    if (heroSectionEl && 'IntersectionObserver' in window) {
        const heroObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                isHeroVisible = entry.isIntersecting;
                heroVisibilityCallbacks.forEach(fn => fn(isHeroVisible));
            });
        }, { threshold: 0.05 });
        heroObserver.observe(heroSectionEl);
    }

    // Smooth, zero-CLS typewriter repeating only "Backend & Full-Stack Engineer"
    // Automatically pauses when #home is scrolled off-screen or tab is hidden
    const HERO_ROLE_TEXT = 'Backend & Full-Stack Engineer';

    function initHeroRoleTypewriter() {
        const $el = $('#heroRoleTypewriter');
        if (!$el.length) return;
        if (prefersReducedMotion) {
            $el.text(HERO_ROLE_TEXT);
            return;
        }

        let charIdx = HERO_ROLE_TEXT.length;
        let isDeleting = true;
        let timerId = null;

        function scheduleNext(delay) {
            if (timerId) clearTimeout(timerId);
            if (!isHeroVisible || document.hidden) {
                timerId = null;
                return;
            }
            timerId = setTimeout(tick, delay);
        }

        function tick() {
            timerId = null;
            if (!isHeroVisible || document.hidden) return;

            if (isDeleting) {
                charIdx = Math.max(0, charIdx - 1);
            } else {
                charIdx = Math.min(HERO_ROLE_TEXT.length, charIdx + 1);
            }
            $el.text(HERO_ROLE_TEXT.slice(0, charIdx));

            let delay = isDeleting ? 36 : 65;
            if (!isDeleting && charIdx === HERO_ROLE_TEXT.length) {
                delay = 2600;
                isDeleting = true;
            } else if (isDeleting && charIdx === 0) {
                isDeleting = false;
                delay = 360;
            }
            scheduleNext(delay);
        }

        function syncPlayState() {
            if (isHeroVisible && !document.hidden) {
                if (!timerId) scheduleNext(650);
            } else if (timerId) {
                clearTimeout(timerId);
                timerId = null;
            }
        }

        heroVisibilityCallbacks.push(syncPlayState);
        document.addEventListener('visibilitychange', syncPlayState);
        scheduleNext(2400);
    }

    initHeroRoleTypewriter();

    // Live Auto-Typing Backend Hero IDE (Developer.cs | Engineer.php | QueryTuning.sql)
    const IDE_TAB_FILES = {
        cs: {
            tabId: 'ideTabCs',
            filename: 'Developer.cs',
            langShort: 'C#',
            langFull: 'C# (.NET 8)',
            console: {
                badge: '200 OK',
                cmd: '$ dotnet run --configuration Release',
                line1: 'ASP.NET Core 8 Minimal API ready • DI & EF Core initialized',
                line2: 'BuildApi() => "Clean, Fast & Scalable Systems" (11ms)'
            },
            lines: [
                { num: 1, plain: '// ASP.NET Core 8 Minimal API Profile', html: '<span class="tok-cm">// ASP.NET Core 8 Minimal API Profile</span>' },
                { num: 2, plain: 'namespace Eqramul.Portfolio.Core;', html: '<span class="tok-kw">namespace</span> <span class="tok-num">Eqramul.Portfolio.Core</span>;' },
                { num: 3, plain: '', html: '&nbsp;' },
                { num: 4, plain: 'public sealed record DeveloperProfile(', html: '<span class="tok-kw">public sealed record</span> <span class="tok-num">DeveloperProfile</span>(' },
                { num: 5, plain: '    string Name = "Eqramul Hasan Tomal",', html: '    <span class="tok-key">string</span> Name = <span class="tok-str">"Eqramul Hasan Tomal"</span>,' },
                { num: 6, plain: '    string Role = "Backend & Full-Stack",', html: '    <span class="tok-key">string</span> Role = <span class="tok-str">"Backend &amp; Full-Stack"</span>,' },
                { num: 7, plain: '    string Framework = "ASP.NET Core 8",', html: '    <span class="tok-key">string</span> Framework = <span class="tok-str">"ASP.NET Core 8"</span>,' },
                { num: 8, plain: '    string Database = "SQL Server + EF Core"', html: '    <span class="tok-key">string</span> Database = <span class="tok-str">"SQL Server + EF Core"</span>' },
                { num: 9, plain: ') {', html: ') {' },
                { num: 10, plain: '    public string BuildApi() =>', html: '    <span class="tok-kw">public</span> <span class="tok-key">string</span> <span class="tok-num">BuildApi</span>() =&gt;' },
                { num: 11, plain: '        "Clean, Fast & Scalable Systems";', html: '        <span class="tok-str">"Clean, Fast &amp; Scalable Systems"</span>;' },
                { num: 12, plain: '}', html: '}' }
            ]
        },
        php: {
            tabId: 'ideTabPhp',
            filename: 'Engineer.php',
            langShort: 'PHP',
            langFull: 'PHP 8.3 (Laravel)',
            console: {
                badge: 'ONLINE',
                cmd: '$ php artisan engineer:profile --env=production',
                line1: 'Laravel 11 + PHP 8.3 booted • Redis cache HIT (3ms)',
                line2: 'architecture() => "Clean APIs & Queue-Driven Jobs"'
            },
            lines: [
                { num: 1, plain: '<?php // Laravel 11 Service Profile', html: '<span class="tok-kw">&lt;?php</span> <span class="tok-cm">// Laravel 11 Service Profile</span>' },
                { num: 2, plain: 'namespace App\\Services;', html: '<span class="tok-kw">namespace</span> <span class="tok-num">App\\Services</span>;' },
                { num: 3, plain: '', html: '&nbsp;' },
                { num: 4, plain: 'final class EngineerProfile {', html: '<span class="tok-kw">final class</span> <span class="tok-num">EngineerProfile</span> {' },
                { num: 5, plain: "    public string $name = 'Eqramul Hasan Tomal';", html: '    <span class="tok-kw">public</span> <span class="tok-key">string</span> $name = <span class="tok-str">\'Eqramul Hasan Tomal\'</span>;' },
                { num: 6, plain: "    public array $stack = [", html: '    <span class="tok-kw">public</span> <span class="tok-key">array</span> $stack = [' },
                { num: 7, plain: "        'PHP 8.3', 'Laravel 11', 'MySQL', 'Redis'", html: '        <span class="tok-str">\'PHP 8.3\'</span>, <span class="tok-str">\'Laravel 11\'</span>, <span class="tok-str">\'MySQL\'</span>, <span class="tok-str">\'Redis\'</span>' },
                { num: 8, plain: '    ];', html: '    ];' },
                { num: 9, plain: '', html: '&nbsp;' },
                { num: 10, plain: '    public function architecture(): string {', html: '    <span class="tok-kw">public function</span> <span class="tok-num">architecture</span>(): <span class="tok-key">string</span> {' },
                { num: 11, plain: "        return 'Clean APIs & Queue-Driven Jobs';", html: '        <span class="tok-kw">return</span> <span class="tok-str">\'Clean APIs &amp; Queue-Driven Jobs\'</span>;' },
                { num: 12, plain: '    }', html: '    }' },
                { num: 13, plain: '}', html: '}' }
            ]
        },
        sql: {
            tabId: 'ideTabSql',
            filename: 'Profile.sql',
            langShort: 'SQL',
            langFull: 'SQL Server (T-SQL)',
            console: {
                badge: '1 ROW',
                cmd: '$ git status -b | grep "Eqramul Portfolio"',
                line1: 'Eqramul Hasan Tomal | Full-Stack Developer | React · Node.js · Modern CSS',
                line2: '(1 row affected) • Execution time: 2ms'
            },
            lines: [
                { num: 1, plain: '-- Full-Stack Engineer Profile', html: '<span class="tok-cm">-- Full-Stack Engineer Profile</span>' },
                { num: 2, plain: 'SELECT', html: '<span class="tok-kw">SELECT</span>' },
                { num: 3, plain: "    FullName  = 'Eqramul Hasan Tomal',", html: '    <span class="tok-key">FullName</span>  = <span class="tok-str">\'Eqramul Hasan Tomal\'</span>,' },
                { num: 4, plain: "    Role      = 'Full-Stack Software Engineer',", html: '    <span class="tok-key">Role</span>      = <span class="tok-str">\'Full-Stack Software Engineer\'</span>,' },
                { num: 5, plain: "    Backend   = 'Node.js, REST APIs, SQL & NoSQL',", html: '    <span class="tok-key">Backend</span>   = <span class="tok-str">\'Node.js, REST APIs, SQL &amp; NoSQL\'</span>,' },
                { num: 6, plain: "    Databases = 'MySQL, PostgreSQL, MongoDB, Redis',", html: '    <span class="tok-key">Databases</span> = <span class="tok-str">\'MySQL, PostgreSQL, MongoDB, Redis\'</span>,' },
                { num: 7, plain: "    Frontend  = 'React, JavaScript, HTML5, CSS3',", html: '    <span class="tok-key">Frontend</span>  = <span class="tok-str">\'React, JavaScript, HTML5, CSS3\'</span>,' },
                { num: 8, plain: "    DevOps    = 'Git, Docker, Linux, CI/CD',", html: '    <span class="tok-key">DevOps</span>    = <span class="tok-str">\'Git, Docker, Linux, CI/CD\'</span>,' },
                { num: 9, plain: "    Location  = 'Available for remote work'", html: '    <span class="tok-key">Location</span>  = <span class="tok-str">\'Available for remote work\'</span>' },
                { num: 10, plain: 'FROM dbo.SoftwareEngineers', html: '<span class="tok-kw">FROM</span> dbo.<span class="tok-num">SoftwareEngineers</span>' },
                { num: 11, plain: "WHERE Handle = 'Eqramul8';", html: '<span class="tok-kw">WHERE</span> <span class="tok-key">Handle</span> = <span class="tok-str">\'Eqramul8\'</span>;' }
            ]
        }
    };

    let activeIdeTabKey = 'cs';

    function escapeHtmlStr(str) {
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    let autoTypeRaf = null;
    function startPortfolioAutoType(tabKey) {
        if (tabKey && IDE_TAB_FILES[tabKey]) {
            activeIdeTabKey = tabKey;
        }
        const activeFile = IDE_TAB_FILES[activeIdeTabKey] || IDE_TAB_FILES.cs;
        const codeLines = activeFile.lines;

        // Sync IDE header, tabpanel ARIA & status bar metadata
        $('#akIdeLangShort').text(activeFile.langShort);
        $('#akIdeLangFull').text(activeFile.langFull);
        $('#akIdePanel').attr('aria-labelledby', activeFile.tabId);

        const $container = $('#akAutoTypeContainer');
        if (!$container.length) {
            return;
        }
        if (autoTypeRaf) {
            cancelAnimationFrame(autoTypeRaf);
        }

        // Precompute character offsets per line
        const offsets = [];
        let totalChars = 0;
        codeLines.forEach((line) => {
            offsets.push(totalChars);
            totalChars += line.plain.length + 1;
        });

        if (prefersReducedMotion) {
            const fullHtml = codeLines.map(
                (line) => `<div class="ak-code-line"><span class="ak-ln">${line.num}</span><span>${line.html}</span></div>`
            ).join('') + `<div class="ak-code-line mt-1"><span class="ak-ln">${codeLines.length + 1}</span><span class="ak-code-cursor"></span></div>`;
            $container.html(fullHtml);
            return;
        }

        let startTime = null;
        const duration = 1250; // Crisp typing speed

        function renderFrame(timestamp) {
            if (!startTime) {
                startTime = timestamp;
            }
            const elapsed = Math.max(0, timestamp - startTime - 120);
            const currentChars = Math.min(totalChars, Math.floor((elapsed / duration) * totalChars));

            let htmlOut = '';
            codeLines.forEach((line, idx) => {
                const lineStart = offsets[idx];
                const lineEnd = lineStart + line.plain.length;

                if (currentChars <= lineStart) {
                    return;
                } else if (currentChars >= lineEnd) {
                    htmlOut += `<div class="ak-code-line"><span class="ak-ln">${line.num}</span><span>${line.html}</span></div>`;
                } else {
                    const subCount = currentChars - lineStart;
                    const subText = escapeHtmlStr(line.plain.substring(0, subCount));
                    htmlOut += `<div class="ak-code-line"><span class="ak-ln">${line.num}</span><span>${subText}<span class="ak-code-cursor"></span></span></div>`;
                }
            });

            if (currentChars >= totalChars) {
                htmlOut += `<div class="ak-code-line mt-1"><span class="ak-ln">${codeLines.length + 1}</span><span class="ak-code-cursor"></span></div>`;
            }

            $container.html(htmlOut);

            if (currentChars < totalChars) {
                autoTypeRaf = requestAnimationFrame(renderFrame);
            }
        }

        autoTypeRaf = requestAnimationFrame(renderFrame);
    }

    startPortfolioAutoType('cs');

    function selectIdeTab($tab, moveFocus = false) {
        const selectedTab = $tab.data('ide-tab');
        if (!selectedTab || !IDE_TAB_FILES[selectedTab]) return;

        $('.ak-file-tab[data-ide-tab]')
            .removeClass('active')
            .attr('aria-selected', 'false')
            .attr('tabindex', '-1');
        $tab.addClass('active')
            .attr('aria-selected', 'true')
            .attr('tabindex', '0');

        if (moveFocus) {
            $tab.trigger('focus');
        }
        startPortfolioAutoType(selectedTab);
        const $console = $('#akIdeConsole');
        if ($console.length && !$console.prop('hidden')) {
            renderIdeConsole(selectedTab, false);
        }
    }

    let consoleRunTimer = null;
    function renderIdeConsole(tabKey, animateRun = true) {
        const activeFile = IDE_TAB_FILES[tabKey] || IDE_TAB_FILES.cs;
        const out = activeFile.console;
        const $console = $('#akIdeConsole');
        if (!$console.length || !out) return;

        if (consoleRunTimer) {
            clearTimeout(consoleRunTimer);
            consoleRunTimer = null;
        }

        $console.prop('hidden', false).addClass('is-open');
        $('#akConsoleCmd').text(out.cmd);

        if (animateRun && !prefersReducedMotion) {
            $('#akConsoleBadge').text('RUN').addClass('is-running');
            $('#akConsoleLine1').text(`Executing ${activeFile.filename}...`);
            $('#akConsoleLine2').text('');
            consoleRunTimer = setTimeout(function () {
                $('#akConsoleBadge').text(out.badge).removeClass('is-running');
                $('#akConsoleLine1').text(out.line1);
                $('#akConsoleLine2').text(out.line2);
            }, 380);
        } else {
            $('#akConsoleBadge').text(out.badge).removeClass('is-running');
            $('#akConsoleLine1').text(out.line1);
            $('#akConsoleLine2').text(out.line2);
        }
    }

    $('#akConsoleCloseBtn').on('click', function () {
        $('#akIdeConsole').removeClass('is-open').prop('hidden', true);
    });

    // Interactive Hero IDE Tab Switching (Developer.cs | Engineer.php | QueryTuning.sql)
    $(document).on('click', '.ak-file-tab[data-ide-tab]', function () {
        selectIdeTab($(this), false);
    });

    // WAI-ARIA Tablist Keyboard Navigation (ArrowLeft / ArrowRight / Home / End)
    $(document).on('keydown', '.ak-file-tab[data-ide-tab]', function (e) {
        const $tabs = $('.ak-file-tab[data-ide-tab]');
        const idx = $tabs.index(this);
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            selectIdeTab($tabs.eq((idx + 1) % $tabs.length), true);
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            selectIdeTab($tabs.eq((idx - 1 + $tabs.length) % $tabs.length), true);
        } else if (e.key === 'Home') {
            e.preventDefault();
            selectIdeTab($tabs.first(), true);
        } else if (e.key === 'End') {
            e.preventDefault();
            selectIdeTab($tabs.last(), true);
        }
    });

    // Run Profile Button -> Replay active IDE tab + reveal live execution console output
    $('#akReplayCodeBtn').on('click', function () {
        const activeFile = IDE_TAB_FILES[activeIdeTabKey] || IDE_TAB_FILES.cs;
        startPortfolioAutoType(activeIdeTabKey);
        renderIdeConsole(activeIdeTabKey, true);
        showToast(`Executed ${activeFile.filename}`, activeFile.console ? activeFile.console.line1 : `Running ${activeFile.langFull}`, 'bi-terminal-fill');
    });

    /* ----------------------------------------------------------------------
       2B. HERO TERMINAL RESUME DOWNLOAD & GIT LOG PROJECTS HOVER POPUP
       ---------------------------------------------------------------------- */
    // Easy-to-edit array for View Projects -> `git log --oneline -3` hover popup
    const HERO_GIT_LOG_PROJECTS = [
        { hash: 'a3f9c1', message: 'feat: E-commerce REST API' },
        { hash: '7be204', message: 'feat: HR & Payroll System' },
        { hash: '1c88de', message: 'fix: Inventory query 4× faster' }
    ];

    function renderHeroGitLogPopup() {
        const $list = $('#heroGitLogList');
        if (!$list.length) return;
        const html = HERO_GIT_LOG_PROJECTS.map(function (item) {
            return (
                '<div class="yd-gitlog-item">' +
                    '<span class="yd-gitlog-hash">' + $('<div>').text(item.hash).html() + '</span>' +
                    '<span class="yd-gitlog-msg">' + $('<div>').text(item.message).html() + '</span>' +
                '</div>'
            );
        }).join('');
        $list.html(html);
    }
    renderHeroGitLogPopup();

    // View Projects button smooth scroll to #projects
    $('#heroViewProjectsBtn').on('click', function (e) {
        const target = document.querySelector('#projects');
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });

    // Unified Resume Download Handler (Honest availability check, no fake progress or fabricated file sizes)
    async function triggerResumeDownload(resumePath) {
        const path = resumePath || 'assets/Eqramul_CV.pdf';
        const triggerNativeDownload = function () {
            const tempLink = document.createElement('a');
            tempLink.href = path;
            tempLink.setAttribute('download', 'Eqramul_CV.pdf');
            document.body.appendChild(tempLink);
            tempLink.click();
            document.body.removeChild(tempLink);
        };

        if (window.location.protocol === 'http:' || window.location.protocol === 'https:') {
            try {
                const response = await fetch(path, { method: 'HEAD', cache: 'no-store' });
                if (!response.ok) {
                    showToast(
                        'Resume PDF Unavailable',
                        'Eqramul_CV.pdf has not been uploaded yet. You can reach out via contact@eqramul.dev.',
                        'bi-info-circle-fill'
                    );
                    return;
                }
                triggerNativeDownload();
                showToast('Downloading Resume', 'Starting download for Eqramul_CV.pdf', 'bi-file-earmark-arrow-down-fill');
            } catch (err) {
                showToast(
                    'Resume PDF Unavailable',
                    'Could not verify Eqramul_CV.pdf right now. Contact contact@eqramul.dev for a direct copy.',
                    'bi-exclamation-circle-fill'
                );
            }
            return;
        }

        // Local file:// preview fallback
        triggerNativeDownload();
        showToast(
            'Opening Resume PDF',
            'If download does not start, ensure Eqramul_CV.pdf is placed in assets/.',
            'bi-file-earmark-arrow-down-fill'
        );
    }

    $(document).on('click', '.download-cv-btn', function (e) {
        e.preventDefault();
        const resumePath = $(this).attr('data-resume-path') || $(this).attr('href') || 'assets/Eqramul_CV.pdf';
        triggerResumeDownload(resumePath);
    });

    // 3D Perspective Tilt on Hero Code Terminal + Interactive Ambient Spotlight (Hero-scoped & passive)
    const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
    const tiltCard = document.getElementById('akHeroTiltCard');
    if (tiltCard && heroSectionEl && !isTouchDevice && !prefersReducedMotion) {
        let tiltRaf = 0;
        let lastClientX = 0;
        let lastClientY = 0;
        let cachedHeroRect = heroSectionEl.getBoundingClientRect();

        window.addEventListener('resize', function () {
            cachedHeroRect = heroSectionEl.getBoundingClientRect();
        }, { passive: true });

        heroSectionEl.addEventListener('mousemove', function (e) {
            if (!isHeroVisible || document.hidden) return;
            lastClientX = e.clientX;
            lastClientY = e.clientY;
            if (tiltRaf) return;
            tiltRaf = requestAnimationFrame(function () {
                tiltRaf = 0;
                const nx = (lastClientX / window.innerWidth - 0.5) * 16;
                const ny = (lastClientY / window.innerHeight - 0.5) * 16;
                tiltCard.style.transform = `perspective(1000px) rotateY(${(nx * 0.45).toFixed(2)}deg) rotateX(${(-ny * 0.45).toFixed(2)}deg)`;

                if (cachedHeroRect.width > 0 && cachedHeroRect.height > 0) {
                    const relX = ((lastClientX - cachedHeroRect.left) / cachedHeroRect.width) * 100;
                    const relY = ((lastClientY - cachedHeroRect.top) / cachedHeroRect.height) * 100;
                    heroSectionEl.style.setProperty('--hero-mx', `${Math.max(0, Math.min(100, relX)).toFixed(1)}%`);
                    heroSectionEl.style.setProperty('--hero-my', `${Math.max(0, Math.min(100, relY)).toFixed(1)}%`);
                }
            });
        }, { passive: true });

        heroSectionEl.addEventListener('mouseleave', function () {
            tiltCard.style.transform = '';
        }, { passive: true });
    }

    /* ----------------------------------------------------------------------
       3. DYNAMIC FOOTER COPYRIGHT YEAR
       ---------------------------------------------------------------------- */
    $('#currentYear').text(new Date().getFullYear());

    /* ----------------------------------------------------------------------
       4. INTERACTIVE 3D SKILLS UNIVERSE GLOBE & JQUERY FILTERABLE SKILLS
       ---------------------------------------------------------------------- */
    const GLOBE_SKILLS = [
        { label: 'PHP 8+', icon: 'bi-code-slash', cat: 'backend' },
        { label: 'Laravel', icon: 'bi-layers-fill', cat: 'backend' },
        { label: 'C#', icon: 'bi-braces', cat: 'backend' },
        { label: 'ASP.NET Core', icon: 'bi-hdd-rack-fill', cat: 'backend' },
        { label: 'Web API', icon: 'bi-cloud-check-fill', cat: 'backend' },
        { label: 'EF Core', icon: 'bi-boxes', cat: 'backend' },
        { label: 'Eloquent', icon: 'bi-database-gear', cat: 'backend' },
        { label: 'REST APIs', icon: 'bi-arrow-left-right', cat: 'backend' },
        { label: 'JWT / OAuth2', icon: 'bi-shield-lock-fill', cat: 'backend' },
        { label: 'SQL Server', icon: 'bi-server', cat: 'database' },
        { label: 'MySQL', icon: 'bi-database-fill', cat: 'database' },
        { label: 'PostgreSQL', icon: 'bi-hdd-stack-fill', cat: 'database' },
        { label: 'Redis', icon: 'bi-lightning-charge-fill', cat: 'database' },
        { label: 'HTML5', icon: 'bi-filetype-html', cat: 'frontend' },
        { label: 'CSS3', icon: 'bi-filetype-css', cat: 'frontend' },
        { label: 'Bootstrap 5', icon: 'bi-bootstrap-fill', cat: 'frontend' },
        { label: 'JavaScript', icon: 'bi-filetype-js', cat: 'frontend' },
        { label: 'jQuery & AJAX', icon: 'bi-lightning-fill', cat: 'frontend' },
        { label: 'Git & GitHub', icon: 'bi-git', cat: 'devops' },
        { label: 'Docker', icon: 'bi-box-seam-fill', cat: 'devops' },
        { label: 'Clean Arch', icon: 'bi-layers-half', cat: 'devops' }
    ];

    function initSkillsGlobe() {
        const container = document.getElementById('skillsGlobeContainer');
        const scene = document.getElementById('skillsGlobeScene');
        if (!container || !scene) {
            return;
        }

        const N = GLOBE_SKILLS.length;
        const goldenAngle = Math.PI * (3 - Math.sqrt(5));
        const nodes = [];

        scene.innerHTML = '';

        // Distribute nodes uniformly on a 3D Fibonacci sphere
        GLOBE_SKILLS.forEach((item, i) => {
            const y = 1 - (i / (N - 1)) * 2; // y from 1 to -1
            const radiusAtY = Math.sqrt(1 - y * y);
            const theta = goldenAngle * i;
            const x = Math.cos(theta) * radiusAtY;
            const z = Math.sin(theta) * radiusAtY;

            const el = document.createElement('div');
            el.className = 'ak-globe-node';
            el.setAttribute('data-skill-label', item.label);
            el.setAttribute('data-skill-cat', item.cat);
            el.innerHTML = `<i class="bi ${item.icon}"></i><span>${item.label}</span>`;
            scene.appendChild(el);

            nodes.push({ x, y, z, el, label: item.label, cat: item.cat });
        });

        let velX = 0.0035;
        let velY = 0.0055;
        let isDragging = false;
        let lastX = 0;
        let lastY = 0;

        function rotatePoints(ax, ay) {
            const cosX = Math.cos(ax);
            const sinX = Math.sin(ax);
            const cosY = Math.cos(ay);
            const sinY = Math.sin(ay);

            nodes.forEach((node) => {
                // Rotate around Y axis
                const x1 = node.x * cosY - node.z * sinY;
                const z1 = node.z * cosY + node.x * sinY;
                // Rotate around X axis
                const y2 = node.y * cosX - z1 * sinX;
                const z2 = z1 * cosX + node.y * sinX;

                node.x = x1;
                node.y = y2;
                node.z = z2;
            });
        }

        let globeRafId = null;
        let isGlobeVisible = true;

        function paintGlobeFrame() {
            const w = container.clientWidth;
            const h = container.clientHeight;
            if (!w || !h) return;

            const radius = Math.min(w, h) * 0.39;
            if (!isDragging && !prefersReducedMotion) {
                rotatePoints(velX, velY);
                velX += (0.0028 - velX) * 0.03;
                velY += (0.005 - velY) * 0.03;
            }

            nodes.forEach((node) => {
                const scale = 0.65 + (node.z + 1) * 0.28; // 0.65 (back) to 1.21 (front)
                const opacity = Math.max(0.22, Math.min(1, 0.3 + (node.z + 1) * 0.38));
                const px = node.x * radius;
                const py = node.y * radius;
                const zIdx = Math.round((node.z + 1) * 20);

                node.el.style.transform = `translate3d(calc(-50% + ${px.toFixed(1)}px), calc(-50% + ${py.toFixed(1)}px), 0) scale(${scale.toFixed(3)})`;
                node.el.style.opacity = opacity.toFixed(2);
                node.el.style.zIndex = zIdx;
            });
        }

        function renderGlobe() {
            globeRafId = null;
            if (!isGlobeVisible || document.hidden || container.offsetParent === null) {
                return;
            }
            paintGlobeFrame();
            if (!prefersReducedMotion) {
                globeRafId = requestAnimationFrame(renderGlobe);
            }
        }

        function startGlobeLoop() {
            if (globeRafId) return;
            paintGlobeFrame();
            if (!prefersReducedMotion && isGlobeVisible && !document.hidden && container.offsetParent !== null) {
                globeRafId = requestAnimationFrame(renderGlobe);
            }
        }

        function stopGlobeLoop() {
            if (globeRafId) {
                cancelAnimationFrame(globeRafId);
                globeRafId = null;
            }
        }

        // Pause RAF loop when #skills globe is scrolled off-screen or hidden
        if ('IntersectionObserver' in window) {
            const globeObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    isGlobeVisible = entry.isIntersecting;
                    if (isGlobeVisible) {
                        startGlobeLoop();
                    } else {
                        stopGlobeLoop();
                    }
                });
            }, { threshold: 0.05 });
            globeObserver.observe(container);
        }

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                stopGlobeLoop();
            } else if (isGlobeVisible) {
                startGlobeLoop();
            }
        });

        // Repaint cleanly on viewport resize / mobile orientation change
        window.addEventListener('resize', function () {
            if (isGlobeVisible) {
                paintGlobeFrame();
            }
        });

        // Pointer drag interaction (scroll-safe on touch devices: never hijacks vertical scroll)
        container.addEventListener('pointerdown', function (e) {
            isDragging = true;
            lastX = e.clientX;
            lastY = e.clientY;
            if (e.pointerType !== 'touch' && container.setPointerCapture) {
                container.setPointerCapture(e.pointerId);
            }
        });

        container.addEventListener('pointermove', function (e) {
            if (!isDragging) {
                return;
            }
            const dx = e.clientX - lastX;
            const dy = e.clientY - lastY;
            lastX = e.clientX;
            lastY = e.clientY;

            // On touch screens, spin horizontally on swipe without fighting vertical page scroll
            if (e.pointerType === 'touch' && Math.abs(dy) > Math.abs(dx) * 1.2) {
                return;
            }

            const ay = dx * 0.0075;
            const ax = e.pointerType === 'touch' ? 0 : -dy * 0.0075;
            rotatePoints(ax, ay);
            velX = ax * 0.45;
            velY = ay * 0.45;
            paintGlobeFrame();
        });

        function endDrag() {
            isDragging = false;
        }
        container.addEventListener('pointerup', endDrag);
        container.addEventListener('pointercancel', endDrag);
        container.addEventListener('lostpointercapture', endDrag);
        window.addEventListener('pointerup', endDrag, { passive: true });
        window.addEventListener('pointercancel', endDrag, { passive: true });
        window.addEventListener('blur', endDrag);

        // Helper: highlight matching globe node, or fall back to its domain nodes
        function highlightSkillOnGlobe($btn) {
            const nodeName = $btn.attr('data-skill-node');
            const category = $btn.closest('.skill-item').attr('data-category');
            $('.ak-globe-node').removeClass('node-active');
            const $exact = nodeName ? $(`.ak-globe-node[data-skill-label="${nodeName}"]`) : $();
            if ($exact.length) {
                $exact.addClass('node-active');
            } else if (category) {
                $(`.ak-globe-node[data-skill-cat="${category}"]`).addClass('node-active');
            }
        }

        // Hover / focus on a skill button previews its node/domain on the globe
        $(document).on('mouseenter focus', '.skill-tech-btn', function () {
            highlightSkillOnGlobe($(this));
        }).on('mouseleave blur', '.skill-tech-btn', function () {
            const $selected = $('.skill-tech-btn.is-selected');
            if ($selected.length) {
                highlightSkillOnGlobe($selected.first());
            } else {
                const activeFilter = $('#skillsFilterNav .filter-tab-btn.active').data('skill-filter');
                $('.ak-globe-node').removeClass('node-active');
                if (activeFilter && activeFilter !== 'all') {
                    $(`.ak-globe-node[data-skill-cat="${activeFilter}"]`).addClass('node-active');
                }
            }
        });

        // Clicking any of the 40 semantic skill buttons selects it & updates live terminal readout
        $(document).on('click', '.skill-tech-btn', function () {
            const $btn = $(this);
            const wasSelected = $btn.hasClass('is-selected');
            $('.skill-tech-btn').removeClass('is-selected').attr('aria-pressed', 'false');

            const activeFilter = $('#skillsFilterNav .filter-tab-btn.active').data('skill-filter') || 'all';
            if (wasSelected) {
                $('#akSkillCmdText').text(FILTER_CMD_NAMES[activeFilter] || 'cat full_stack_skills.json');
                $('.ak-globe-node').removeClass('node-active');
                if (activeFilter !== 'all') {
                    $(`.ak-globe-node[data-skill-cat="${activeFilter}"]`).addClass('node-active');
                }
                return;
            }

            $btn.addClass('is-selected').attr('aria-pressed', 'true');
            const label = $btn.text().trim();
            const category = $btn.closest('.skill-item').attr('data-category') || 'stack';
            const tier = $btn.attr('data-skill-tier') === 'Core' ? ' [Core]' : '';
            $('#akSkillCmdText').text(`inspect --${category} "${label}"${tier}`);
            highlightSkillOnGlobe($btn);
        });

        // Hovering a 3D globe node highlights the corresponding skill button in skill_tree.json
        $(document).on('mouseenter', '.ak-globe-node', function () {
            const label = $(this).attr('data-skill-label');
            $(`.skill-tech-btn[data-skill-node="${label}"]`).addClass('btn-pulse-active');
        }).on('mouseleave', '.ak-globe-node', function () {
            $('.skill-tech-btn').removeClass('btn-pulse-active');
        });

        startGlobeLoop();
    }

    initSkillsGlobe();

    // Skills Category Filter Tabs (All | Backend | Frontend | Database | DevOps)
    const FILTER_CMD_NAMES = {
        all: 'cat full_stack_skills.json',
        backend: 'cat backend_laravel_dotnet.json',
        frontend: 'cat frontend_ui_stack.json',
        database: 'cat relational_databases.json',
        devops: 'cat devops_architecture.json'
    };

    $('#skillsFilterNav .filter-tab-btn').on('click', function () {
        const filterValue = $(this).data('skill-filter');
        $('#skillsFilterNav .filter-tab-btn').removeClass('active').attr('aria-pressed', 'false');
        $(this).addClass('active').attr('aria-pressed', 'true');
        $('.skill-tech-btn').removeClass('is-selected').attr('aria-pressed', 'false');
        $('#akSkillCmdText').text(FILTER_CMD_NAMES[filterValue] || 'cat full_stack_skills.json');

        if (filterValue === 'all') {
            $('#skillsGrid .skill-item').stop(true, true).slideDown(260, function () {
                if (typeof refreshScrollMetrics === 'function') refreshScrollMetrics();
            });
            $('.ak-globe-node').removeClass('node-active');
        } else {
            $('#skillsGrid .skill-item').each(function () {
                const itemCategory = $(this).data('category');
                if (itemCategory === filterValue) {
                    $(this).stop(true, true).slideDown(260, function () {
                        if (typeof refreshScrollMetrics === 'function') refreshScrollMetrics();
                    });
                } else {
                    $(this).stop(true, true).slideUp(180, function () {
                        if (typeof refreshScrollMetrics === 'function') refreshScrollMetrics();
                    });
                }
            });
            // Highlight matching category nodes on the 3D globe
            $('.ak-globe-node').removeClass('node-active');
            $(`.ak-globe-node[data-skill-cat="${filterValue}"]`).addClass('node-active');
        }
    });

    /* ----------------------------------------------------------------------
       5. DIRECT CONTACT FORM, UBUNTU BASH ANIMATION & ONE-CLICK EMAIL COPY
       ---------------------------------------------------------------------- */
    // Safe Clipboard Helper with Promise Rejection Fallback
    function copyTextToClipboard(text) {
        return new Promise(function (resolve, reject) {
            const fallbackCopy = function () {
                try {
                    const $temp = $('<textarea>').css({
                        position: 'fixed',
                        top: '-9999px',
                        left: '-9999px',
                        opacity: 0
                    });
                    $('body').append($temp);
                    $temp.val(text).trigger('select');
                    const ok = document.execCommand('copy');
                    $temp.remove();
                    if (ok) resolve();
                    else reject(new Error('execCommand copy failed'));
                } catch (err) {
                    reject(err);
                }
            };

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(resolve).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }
        });
    }

    // Ubuntu Bash Terminal: Play Once on First Desktop Viewport Entry (<= 0.9s, links stay clickable)
    function initUbuntuBashAnimation() {
        const $card = $('.ubuntu-terminal-card');
        const $blocks = $card.find('.ubuntu-cmd-block');
        if (!$blocks.length) return;

        const isCompactViewport = window.matchMedia('(max-width: 991.98px)').matches;
        if (prefersReducedMotion || isCompactViewport || !('IntersectionObserver' in window) || !$card[0]) {
            return;
        }

        const cmdList = [];
        $blocks.each(function () {
            const $block = $(this);
            const $cmd = $block.find('.u-cmd');
            const fullText = $cmd.attr('data-full-cmd') || $cmd.text().trim();
            $cmd.attr('data-full-cmd', fullText);
            cmdList.push({ $block, $cmd, fullText });
        });

        let hasPlayed = false;

        function playOnce() {
            if (hasPlayed) return;
            hasPlayed = true;

            // Keep all output links visible & clickable; animate only the typed command prompts rapidly
            cmdList.forEach(item => item.$cmd.text(''));

            let currentIdx = 0;
            function runNextCommand() {
                if (currentIdx >= cmdList.length) {
                    $('.u-typing-cursor').remove();
                    return;
                }
                const item = cmdList[currentIdx];
                $('.u-typing-cursor').remove();
                const $cursor = $('<span class="u-typing-cursor" aria-hidden="true"></span>');
                item.$cmd.after($cursor);

                let charIdx = 0;
                const text = item.fullText;
                const step = Math.max(1, Math.ceil(text.length / 8));

                const typeTimer = setInterval(function () {
                    charIdx = Math.min(text.length, charIdx + step);
                    item.$cmd.text(text.slice(0, charIdx));
                    if (charIdx >= text.length) {
                        clearInterval(typeTimer);
                        currentIdx++;
                        setTimeout(runNextCommand, 45);
                    }
                }, 16);
            }

            runNextCommand();
        }

        const observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    obs.unobserve(entry.target);
                    playOnce();
                }
            });
        }, { threshold: 0.2 });

        observer.observe($card[0]);
    }

    initUbuntuBashAnimation();

    // One-Click Copy Email with Inline Button Micro-Feedback (`copy` -> `copied`)
    $(document).on('click', '.copy-email-btn', function () {
        const $btn = $(this);
        const email = $btn.data('email') || 'contact@eqramul.dev';

        copyTextToClipboard(email).then(function () {
            if ($btn.hasClass('u-action-btn') && !$btn.hasClass('is-copied')) {
                const origHtml = $btn.html();
                $btn.addClass('is-copied').html('<i class="bi bi-check2" aria-hidden="true"></i><span>copied</span>');
                setTimeout(function () {
                    $btn.removeClass('is-copied').html(origHtml);
                }, 2000);
            }
            showToast('Email Copied', `${email} copied to clipboard`, 'bi-clipboard-check-fill');
        }).catch(function () {
            showToast('Copy Manually', `Email address: ${email}`, 'bi-envelope-at-fill');
        });
    });

    // Clear inline validation state & aria-invalid as the user types
    $('#portfolioContactForm .custom-form-control').on('input', function () {
        $(this).removeClass('is-invalid is-valid').attr('aria-invalid', 'false');
    });

    let lastFormattedContactMessage = '';

    // Direct Message Form Validation & Honest Static-Mode Email Handoff (Preserves User Input)
    $('#portfolioContactForm').on('submit', function (e) {
        e.preventDefault();
        const $name = $('#contactName');
        const $email = $('#contactEmail');
        const $subject = $('#contactSubject');
        const $message = $('#contactMessage');

        const name = $name.val().trim();
        const email = $email.val().trim();
        const subject = $subject.val().trim() || 'Portfolio Inquiry';
        const message = $message.val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        let $firstInvalid = null;

        const nameInvalid = !name;
        $name.toggleClass('is-invalid', nameInvalid).toggleClass('is-valid', !nameInvalid).attr('aria-invalid', String(nameInvalid));
        if (nameInvalid && !$firstInvalid) $firstInvalid = $name;

        const emailInvalid = !emailRegex.test(email);
        $email.toggleClass('is-invalid', emailInvalid).toggleClass('is-valid', !emailInvalid).attr('aria-invalid', String(emailInvalid));
        if (emailInvalid && !$firstInvalid) $firstInvalid = $email;

        const messageInvalid = !message;
        $message.toggleClass('is-invalid', messageInvalid).toggleClass('is-valid', !messageInvalid).attr('aria-invalid', String(messageInvalid));
        if (messageInvalid && !$firstInvalid) $firstInvalid = $message;

        if ($firstInvalid) {
            $firstInvalid.trigger('focus');
            showToast('Check Required Fields', 'Please complete the highlighted fields before continuing.', 'bi-exclamation-triangle-fill');
            return;
        }

        const emailBody = `Name: ${name}\nReply-To: ${email}\n\n${message}`;
        lastFormattedContactMessage = `To: contact@eqramul.dev\nSubject: ${subject}\n${emailBody}`;
        const fullMailto = `mailto:contact@eqramul.dev?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(emailBody)}`;
        const isLongMailto = fullMailto.length > 1900;
        const safeMailto = isLongMailto
            ? `mailto:contact@eqramul.dev?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(emailBody.slice(0, 900) + '\n\n[Message truncated for mailto URL limit — use Copy Message to paste full text]')}`
            : fullMailto;

        $('#contactMailtoLink').attr('href', safeMailto);
        const longNote = isLongMailto ? ' Because your message is long, click <strong>Copy Message</strong> to paste the full text cleanly.' : '';
        $('#contactSuccessSummary').html(
            `This static frontend does not transmit emails directly. Your draft from <strong>${$('<div>').text(name).html()}</strong> regarding <strong>${$('<div>').text(subject).html()}</strong> is preserved above — open it in your email app or copy it to send to <strong>contact@eqramul.dev</strong>.${longNote}`
        );
        $('#contactSuccessPreview').removeClass('d-none');
        showToast('Email Draft Ready', 'Open your email client or copy your formatted message below.', 'bi-envelope-check-fill');
    });

    // Copy formatted message from Contact Ready panel
    $('#contactCopyMsgBtn').on('click', function () {
        if (!lastFormattedContactMessage) return;
        const $btn = $(this);
        copyTextToClipboard(lastFormattedContactMessage).then(function () {
            const origHtml = $btn.html();
            $btn.html('<i class="bi bi-check2" aria-hidden="true"></i><span>Copied!</span>');
            setTimeout(function () {
                $btn.html(origHtml);
            }, 2000);
            showToast('Message Copied', 'Formatted message copied to clipboard', 'bi-clipboard-check-fill');
        }).catch(function () {
            showToast('Copy Failed', 'Please select and copy your message from the form above.', 'bi-exclamation-circle-fill');
        });
    });

    /* ----------------------------------------------------------------------
       6. PASSIVE RAF-THROTTLED SCROLL-SPY, MOBILE DRAWER & BACK TO TOP
       ---------------------------------------------------------------------- */
    const mainNavbarEl = document.getElementById('mainNavbar');
    const backToTopEl = document.getElementById('backToTopBtn');
    const progressBarEl = document.getElementById('scrollProgressBar');
    const sectionEls = Array.from(document.querySelectorAll('main section[id]'));
    const $navLinks = $('#mainNavLinks .nav-link, .mobile-nav-list .mobile-nav-link');

    let sectionMetrics = [];
    let maxScrollable = 0;
    let lastScrolledState = null;
    let lastBackToTopState = null;
    let lastActiveSectionId = null;
    let scrollTicking = false;

    function refreshScrollMetrics() {
        const scrollY = window.scrollY || window.pageYOffset || 0;
        maxScrollable = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
        sectionMetrics = sectionEls.map(function (sec) {
            return {
                id: sec.id,
                top: sec.getBoundingClientRect().top + scrollY - 140
            };
        });
    }

    function applyScrollUpdates() {
        scrollTicking = false;
        const scrollPos = window.scrollY || window.pageYOffset || 0;

        // Sticky Navbar Shadow (write only on state change)
        const isScrolled = scrollPos > 30;
        if (mainNavbarEl && isScrolled !== lastScrolledState) {
            lastScrolledState = isScrolled;
            mainNavbarEl.classList.toggle('navbar-scrolled', isScrolled);
        }

        // Back to Top visibility (write only on state change)
        const showBackToTop = scrollPos > 420;
        if (backToTopEl && showBackToTop !== lastBackToTopState) {
            lastBackToTopState = showBackToTop;
            backToTopEl.classList.toggle('visible', showBackToTop);
        }

        // Top Hairline Scroll Progress Bar (GPU-only transform, zero layout read)
        if (progressBarEl) {
            const ratio = maxScrollable > 0 ? Math.min(1, Math.max(0, scrollPos / maxScrollable)) : 0;
            progressBarEl.style.transform = `scaleX(${ratio.toFixed(4)})`;
        }

        // Active Section Scroll-Spy (uses cached offsets — zero layout thrashing)
        let currentSectionId = 'home';
        for (let i = 0; i < sectionMetrics.length; i++) {
            if (scrollPos >= sectionMetrics[i].top) {
                currentSectionId = sectionMetrics[i].id;
            }
        }

        if (currentSectionId !== lastActiveSectionId) {
            lastActiveSectionId = currentSectionId;
            $navLinks.removeClass('active').removeAttr('aria-current');
            $navLinks.filter(`[href="#${currentSectionId}"]`).addClass('active').attr('aria-current', 'location');
        }
    }

    function onPassiveScroll() {
        if (!scrollTicking) {
            scrollTicking = true;
            requestAnimationFrame(applyScrollUpdates);
        }
    }

    let resizeMetricsTimer = null;
    window.addEventListener('resize', function () {
        if (resizeMetricsTimer) clearTimeout(resizeMetricsTimer);
        resizeMetricsTimer = setTimeout(function () {
            refreshScrollMetrics();
            applyScrollUpdates();
        }, 120);
    }, { passive: true });

    window.addEventListener('load', function () {
        refreshScrollMetrics();
        applyScrollUpdates();
    }, { passive: true });

    window.addEventListener('scroll', onPassiveScroll, { passive: true });
    refreshScrollMetrics();
    applyScrollUpdates();

    /* ----------------------------------------------------------------------
       6B. MODERN SCROLL-TRIGGERED REVEAL CHOREOGRAPHY (IntersectionObserver)
       ---------------------------------------------------------------------- */
    function initScrollRevealEngine() {
        if (prefersReducedMotion || !('IntersectionObserver' in window)) {
            return;
        }

        const revealGroups = [
            // Section 2: Skills (#skills)
            { selector: '#skills .ak-section-header', anim: 'sr-up', stagger: 0 },
            { selector: '#skills .ak-globe-stage', anim: 'sr-left', stagger: 0, baseDelay: 80 },
            { selector: '#skills .ak-skill-tree-card', anim: 'sr-right', stagger: 0, baseDelay: 140 },

            // Section 3: Experience & Education (#resume)
            { selector: '#resume .text-center.mb-5', anim: 'sr-up', stagger: 0 },
            { selector: '#resume .col-lg-6 > .d-flex', anim: 'sr-up', stagger: 90 },
            { selector: '#resume .timeline-card', anim: 'sr-up', stagger: 100, resetPerParent: true },

            // Section 4: Featured Projects (#projects)
            { selector: '#projects .text-center.mb-5', anim: 'sr-up', stagger: 0 },
            { selector: '#projectsGrid > [class*="col-"]', anim: 'sr-scale', stagger: 95, mod: 3 },

            // Section 5: Testimonials / Reviews (#testimonials)
            { selector: '#testimonials .text-center.mb-5', anim: 'sr-up', stagger: 0 },
            { selector: '#testimonials .row > [class*="col-"]', anim: 'sr-scale', stagger: 105, mod: 3 },

            // Section 6: Direct Contact (#contact)
            { selector: '#contact .text-center.mb-5', anim: 'sr-up', stagger: 0 },
            { selector: '#contact .contact-bash-col', anim: 'sr-left', stagger: 0, baseDelay: 70 },
            { selector: '#contact .contact-form-col', anim: 'sr-right', stagger: 0, baseDelay: 140 },

            // Footer
            { selector: '.ashik-footer .ashik-footer-col', anim: 'sr-up', stagger: 95 },
            { selector: '.ashik-footer .ashik-footer-bottom', anim: 'sr-up', stagger: 0, baseDelay: 120 }
        ];

        const targets = [];

        revealGroups.forEach(function (group) {
            const nodes = document.querySelectorAll(group.selector);
            const parentCounters = new Map();

            nodes.forEach(function (el, idx) {
                if (el.classList.contains('sr-item')) return;

                let stepIdx = idx;
                if (group.resetPerParent && el.parentElement) {
                    const count = parentCounters.get(el.parentElement) || 0;
                    stepIdx = count;
                    parentCounters.set(el.parentElement, count + 1);
                }
                if (group.mod) {
                    stepIdx = stepIdx % group.mod;
                }

                const delayMs = (group.baseDelay || 0) + stepIdx * (group.stagger || 0);
                el.classList.add('sr-item', group.anim);
                el.style.setProperty('--sr-delay', `${delayMs}ms`);
                targets.push(el);
            });
        });

        if (!targets.length) return;

        // Enable hidden initial states only after elements are registered
        document.documentElement.classList.add('sr-ready');

        const observer = new IntersectionObserver(
            function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('sr-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.08,
                rootMargin: '0px 0px -45px 0px'
            }
        );

        targets.forEach(function (el) {
            const rect = el.getBoundingClientRect();
            // Immediately reveal anything already above or inside the initial viewport
            if (rect.top < window.innerHeight * 0.94) {
                el.classList.add('sr-visible');
            } else {
                observer.observe(el);
            }
        });
    }

    initScrollRevealEngine();

    /* ----------------------------------------------------------------------
       6C. DEVELOPER COMMAND PALETTE (Ctrl+K / ⌘K — Full ARIA Combobox & Focus Trap)
       ---------------------------------------------------------------------- */
    function initCommandPalette() {
        const $backdrop = $('#cmdPaletteBackdrop');
        const $input = $('#cmdPaletteInput');
        const $list = $('#cmdPaletteList');
        if (!$backdrop.length || !$input.length || !$list.length) return;

        const COMMANDS = [
            { group: 'Navigation', label: 'Go to Home', hint: '#home', icon: 'bi-house-door', keywords: 'hero top start', run: () => document.querySelector('#home')?.scrollIntoView({ behavior: 'smooth' }) },
            { group: 'Navigation', label: 'Explore Skills & Tech Stack', hint: '#skills', icon: 'bi-cpu', keywords: 'stack laravel dotnet sql', run: () => document.querySelector('#skills')?.scrollIntoView({ behavior: 'smooth' }) },
            { group: 'Navigation', label: 'View Experience & Education', hint: '#resume', icon: 'bi-briefcase', keywords: 'career timeline work', run: () => document.querySelector('#resume')?.scrollIntoView({ behavior: 'smooth' }) },
            { group: 'Navigation', label: 'Featured Engineering Work', hint: '#projects', icon: 'bi-code-square', keywords: 'portfolio apps github', run: () => document.querySelector('#projects')?.scrollIntoView({ behavior: 'smooth' }) },
            { group: 'Navigation', label: 'Reviews & Recommendations', hint: '#testimonials', icon: 'bi-chat-quote', keywords: 'feedback endorsements', run: () => document.querySelector('#testimonials')?.scrollIntoView({ behavior: 'smooth' }) },
            { group: 'Navigation', label: 'Get In Touch', hint: '#contact', icon: 'bi-terminal', keywords: 'email message ubuntu', run: () => document.querySelector('#contact')?.scrollIntoView({ behavior: 'smooth' }) },

            { group: 'Quick Actions', label: 'Download Resume (PDF)', hint: 'Eqramul_CV.pdf', icon: 'bi-file-earmark-arrow-down', keywords: 'cv pdf', run: () => triggerResumeDownload('assets/Eqramul_CV.pdf') },
            { group: 'Quick Actions', label: 'Copy Email Address', hint: 'contact@eqramul.dev', icon: 'bi-clipboard-check', keywords: 'mail clipboard', run: () => $('.copy-email-btn').first().trigger('click') },
            { group: 'Quick Actions', label: 'Open GitHub Profile', hint: 'github.com', icon: 'bi-github', keywords: 'code repos', run: () => window.open('https://github.com/Eqramul8', '_blank', 'noopener,noreferrer') },
            { group: 'Quick Actions', label: 'Hero IDE: C# (.NET 8)', hint: 'Developer.cs', icon: 'bi-filetype-cs', keywords: 'csharp dotnet code', run: () => { $('.ak-file-tab[data-ide-tab="cs"]').trigger('click'); document.querySelector('#home')?.scrollIntoView({ behavior: 'smooth' }); } },
            { group: 'Quick Actions', label: 'Hero IDE: PHP Laravel', hint: 'Engineer.php', icon: 'bi-filetype-php', keywords: 'php laravel code', run: () => { $('.ak-file-tab[data-ide-tab="php"]').trigger('click'); document.querySelector('#home')?.scrollIntoView({ behavior: 'smooth' }); } },
            { group: 'Quick Actions', label: 'Hero IDE: SQL Profile Query', hint: 'Profile.sql', icon: 'bi-filetype-sql', keywords: 'sql database profile skills select', run: () => { $('.ak-file-tab[data-ide-tab="sql"]').trigger('click'); document.querySelector('#home')?.scrollIntoView({ behavior: 'smooth' }); } },

            { group: 'Appearance', label: 'Theme: Obsidian Dark', hint: 'dark', icon: 'bi-moon-stars-fill', keywords: 'surface color mode night', run: () => applySurfaceTheme('dark', true) },
            { group: 'Appearance', label: 'Theme: Daylight Clean', hint: 'light', icon: 'bi-sun-fill', keywords: 'white surface mode day', run: () => applySurfaceTheme('light', true) }
        ];

        let filtered = COMMANDS.slice();
        let activeIndex = 0;
        let previouslyFocusedEl = null;

        function syncAriaActive() {
            const $btns = $list.find('.cmd-item-btn');
            $btns.removeClass('active').attr('aria-selected', 'false');
            if (!filtered.length) {
                $input.removeAttr('aria-activedescendant');
                return;
            }
            const $active = $btns.eq(activeIndex).addClass('active').attr('aria-selected', 'true');
            if ($active.length) {
                $input.attr('aria-activedescendant', $active.attr('id'));
                $active[0].scrollIntoView({ block: 'nearest' });
            }
        }

        function renderList(query) {
            const q = (query || '').trim().toLowerCase();
            filtered = COMMANDS.filter((c) => {
                if (!q) return true;
                return `${c.group} ${c.label} ${c.hint} ${c.keywords}`.toLowerCase().includes(q);
            });
            activeIndex = 0;

            if (!filtered.length) {
                $list.html('<div class="cmd-empty-state font-mono" role="status">No matching command found.</div>');
                $input.removeAttr('aria-activedescendant');
                return;
            }

            let html = '';
            let lastGroup = '';
            filtered.forEach((item, idx) => {
                if (item.group !== lastGroup) {
                    html += `<div class="cmd-group-label" aria-hidden="true">${item.group}</div>`;
                    lastGroup = item.group;
                }
                const isFirst = idx === 0;
                html += `<button type="button" id="cmd-opt-${idx}" class="cmd-item-btn${isFirst ? ' active' : ''}" data-cmd-idx="${idx}" role="option" aria-selected="${isFirst}" tabindex="-1">` +
                    `<span class="cmd-item-left"><i class="bi ${item.icon}" aria-hidden="true"></i><span>${item.label}</span></span>` +
                    `<span class="cmd-item-hint">${item.hint}</span>` +
                    `</button>`;
            });
            $list.html(html);
            syncAriaActive();
        }

        function openPalette() {
            previouslyFocusedEl = document.activeElement;
            $backdrop.addClass('open').attr('aria-hidden', 'false');
            $input.attr('aria-expanded', 'true').val('');
            renderList('');
            setTimeout(() => $input.trigger('focus'), 30);
        }

        function closePalette(restoreFocus = true) {
            $backdrop.removeClass('open').attr('aria-hidden', 'true');
            $input.attr('aria-expanded', 'false').removeAttr('aria-activedescendant');
            if (restoreFocus && previouslyFocusedEl && typeof previouslyFocusedEl.focus === 'function') {
                previouslyFocusedEl.focus();
            }
            previouslyFocusedEl = null;
        }

        function executeIndex(idx) {
            const cmd = filtered[idx];
            if (!cmd) return;
            closePalette(false);
            cmd.run();
        }

        function updateActive(newIdx) {
            if (!filtered.length) return;
            activeIndex = (newIdx + filtered.length) % filtered.length;
            syncAriaActive();
        }

        $('#navCmdPaletteBtn').on('click', openPalette);

        $backdrop.on('click', function (e) {
            if (e.target === $backdrop[0]) {
                closePalette(true);
            }
        });

        $input.on('input', function () {
            renderList($(this).val());
        });

        $list.on('click', '.cmd-item-btn', function () {
            executeIndex(parseInt($(this).attr('data-cmd-idx'), 10));
        });

        $list.on('mouseenter', '.cmd-item-btn', function () {
            activeIndex = parseInt($(this).attr('data-cmd-idx'), 10);
            syncAriaActive();
        });

        $(document).on('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                if ($backdrop.hasClass('open')) {
                    closePalette(true);
                } else {
                    openPalette();
                }
                return;
            }
            if (!$backdrop.hasClass('open')) return;

            if (e.key === 'Escape') {
                e.preventDefault();
                closePalette(true);
            } else if (e.key === 'Tab') {
                // Focus trap inside modal: keep focus on search input
                e.preventDefault();
                $input.trigger('focus');
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                updateActive(activeIndex + 1);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                updateActive(activeIndex - 1);
            } else if (e.key === 'Enter') {
                e.preventDefault();
                executeIndex(activeIndex);
            }
        });
    }

    initCommandPalette();

    // Back to Top Click
    $('#backToTopBtn').on('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Mobile Offcanvas Navigation: close drawer first so Bootstrap unlocks body scroll & focus, then scroll cleanly to exact target
    let pendingDrawerTarget = null;
    let pendingDrawerFocus = null;

    const mobileDrawerEl = document.getElementById('mobileNavDrawer');
    if (mobileDrawerEl) {
        mobileDrawerEl.addEventListener('hidden.bs.offcanvas', function () {
            if (!pendingDrawerTarget) return;
            const selector = pendingDrawerTarget;
            const focusSelector = pendingDrawerFocus;
            pendingDrawerTarget = null;
            pendingDrawerFocus = null;

            const targetEl = document.querySelector(selector);
            if (!targetEl) return;

            // Wait one frame after Bootstrap finishes focus-return & overflow unlock
            requestAnimationFrame(function () {
                const navHeight = mainNavbarEl ? mainNavbarEl.offsetHeight : 68;
                const targetTop = Math.max(0, targetEl.getBoundingClientRect().top + (window.scrollY || window.pageYOffset || 0) - navHeight - 14);
                window.scrollTo({
                    top: targetTop,
                    behavior: prefersReducedMotion ? 'auto' : 'smooth'
                });
                if (history.replaceState) {
                    history.replaceState(null, '', selector);
                }
                if (focusSelector) {
                    const focusEl = document.querySelector(focusSelector);
                    if (focusEl) {
                        setTimeout(function () {
                            try {
                                focusEl.focus({ preventScroll: true });
                            } catch (err) {
                                focusEl.focus();
                            }
                        }, prefersReducedMotion ? 20 : 420);
                    }
                }
            });
        });
    }

    $('.mobile-nav-link, .mobile-close-trigger, #mobileNavDrawer .navbar-brand-box').on('click', function (e) {
        const href = $(this).attr('href');
        if (!href || !href.startsWith('#')) return;

        e.preventDefault();
        pendingDrawerTarget = href;
        pendingDrawerFocus = $(this).attr('data-focus-target') || null;

        if (mobileDrawerEl) {
            const instance = bootstrap.Offcanvas.getOrCreateInstance(mobileDrawerEl);
            instance.hide();
        }
    });

    /* ----------------------------------------------------------------------
       7. GLOBAL TOAST HELPER
       ---------------------------------------------------------------------- */
    let toastTimer = null;
    function showToast(title, message, iconClass = 'bi-check-circle-fill') {
        $('#globalToastTitle').text(title);
        $('#globalToastMsg').text(message);
        $('#globalToastIcon').attr('class', `bi ${iconClass} text-accent fs-5`);
        $('#globalToast').addClass('show');

        if (toastTimer) {
            clearTimeout(toastTimer);
        }
        toastTimer = setTimeout(function () {
            $('#globalToast').removeClass('show');
        }, 3400);
    }
});
