@extends('frontend.layouts.app')
@section('content')
<!-- HERO -->
<section id="hero">
  <div class="hero-glow-1"></div>
  <div class="hero-glow-2"></div>
  <div class="container">
    <div class="hero-grid">
      <div class="hero-content">
        <div class="hero-eyebrow">
          <span class="dot"></span>
          Available for new projects
        </div>
        <h1 class="hero-name">Zillur <br><span class="gradient-text">Rahman</span></h1>
        <div class="hero-role">Software Engineer (PHP, Laravel)</div>
        <p class="hero-desc">Building powerful, scalable web applications with PHP, Laravel & modern technologies. I focus on solving tough digital problems that directly impact a business's bottom line—whether that's engineering secure, anti-piracy encrypted streaming for IPTV/OTT platforms, building real-time synchronized E-Commerce and POS systems, or architecting fast, secure REST APIs with seamless payment integrations.</p>
        <div class="hero-tags">
          <span class="tag">Laravel 7+</span>
          <span class="tag">PHP 5.6 to 8+</span>
          <span class="tag">MySQL</span>
          <span class="tag">PostgreSQL</span>
          <span class="tag">MongoDB</span>
          <span class="tag">REST APIs</span>
          <span class="tag">POS Systems</span>
          <span class="tag">ERP Software</span>
          <span class="tag">IPTV/Streaming Platforms</span>
          <span class="tag">OTT Platforms</span>
          <span class="tag">React.js</span>
          <span class="tag">Next.js</span>
          <span class="tag">Payment APIs</span>
          <span class="tag">Linux Server</span>
        </div>
        <div class="hero-btns">
          <a href="#projects" class="btn-primary">
            <span>⬡</span> View Projects
          </a>
          <a href="#contact" class="btn-secondary">
            <span>✉</span> Contact Me
          </a>
        </div>
      </div>

      <div class="hero-visual">
        <div class="avatar-card">
          <div class="avatar-initials">
            <img src="{{ asset('assets/frontend/images/me.png') }}" alt="Zillur Rahman" class="avatar-img">
          </div>
          <div class="avatar-name">Zillur Rahman</div>
          <div class="avatar-title" style="margin-bottom: 0px;">// software_engineer</div>
          <div class="avatar-title">// (php_laravel)</div>
          <div class="avatar-stats">
            <div class="stat-item">
              <div class="stat-num">4+</div>
              <div class="stat-label">Years Professional Exp.</div>
            </div>
            <div class="stat-item">
              <div class="stat-num">70+</div>
              <div class="stat-label">Projects</div>
            </div>
            {{-- <div class="stat-item">
              <div class="stat-num">30+</div>
              <div class="stat-label">Clients</div>
            </div> --}}
            {{-- <div class="stat-item">
              <div class="stat-num">100%</div>
              <div class="stat-label">Satisfaction</div>
            </div> --}}
          </div>
          <div class="floating-badges">
            <span class="fbadge">Laravel 7+</span>
            <span class="fbadge">PHP 5.6 to 8+</span>
            <span class="fbadge">CodeIgniter</span>
            <span class="fbadge">MySQL</span>
            <span class="fbadge">MongoDB</span>
            <span class="fbadge">PostgreSQL</span>
            <span class="fbadge">Bootstrap</span>
            <span class="fbadge">JavaScript</span>
            <span class="fbadge">JQuery</span>
            <span class="fbadge">React.js</span>
            <span class="fbadge">Next.js</span>
            <span class="fbadge">REST API</span>
            <span class="fbadge">Linux Server</span>
            <span class="fbadge">Docker</span>
            <span class="fbadge">Git</span>
            <span class="fbadge">FFmpeg</span>
            <span class="fbadge">Claude.ai</span>
            <span class="fbadge">ChatGPT</span>
            <span class="fbadge">Gemini</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section id="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-img-wrap reveal">
        <div class="about-code-card">
          <div class="code-topbar">
            <span class="code-dot cd-red"></span>
            <span class="code-dot cd-yellow"></span>
            <span class="code-dot cd-green"></span>
            <span class="code-file">Engineer.php</span>
          </div>
          <div class="code-body">
            <div><span class="c-purple">&lt;?php</span></div>
            <div>&nbsp;</div>
            <div><span class="c-blue">class</span> <span class="c-yellow">ZillurRahman</span></div>
            <div>{</div>
            <div>&nbsp;&nbsp;<span class="c-blue">public</span> <span class="c-cyan">string</span> $role =</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'Software Engineer (PHP, Laravel)'</span>;</div>
            <div>&nbsp;</div>
            <div>&nbsp;&nbsp;<span class="c-blue">public</span> <span class="c-cyan">array</span> $skills = [</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'PHP 5.6 - 8+'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'Laravel 7+'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'CodeIgniter'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'MySQL / MongoDB / PostgreSQL'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'RESTful APIs'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'Bootstrap, Material UI'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'Javascript / JQuery'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'React.js'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'Next.js'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'Git'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'Docker'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'Linux Server / Apache / Nginx'</span>,</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">'FFmpeg'</span>,</div>
            <div>&nbsp;&nbsp;];</div>
            <div>&nbsp;</div>
            <div>&nbsp;&nbsp;<span class="c-blue">public function</span> <span class="c-yellow">passion</span>()</div>
            <div>&nbsp;&nbsp;{</div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-blue">return</span> <span class="c-green">'Building</span></div>
            <div>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="c-green">scalable systems'</span>;</div>
            <div>&nbsp;&nbsp;}</div>
            <div>}</div>
          </div>
        </div>
      </div>

      <div class="about-content reveal reveal-delay-2">
        <div class="section-tag">About Me</div>
        <h2 class="section-title">Software Engineer <span class="gradient-text">(PHP, Laravel)</span></h2>
        <p class="about-text">I am an experienced Software Engineer & Full Stack Web Developer specializing in PHP and the Laravel ecosystem. I focus on architecting robust, scalable, and high-performance web applications that solve real-world business challenges.
        My expertise spans building complex POS and ERP systems, securing IPTV/OTT streaming platforms, and developing high-converting e-commerce solutions. I thrive on turning complex business logic into clean, maintainable, and efficient code that helps businesses scale.</p>
        <p class="about-text">With 4+ years of hands-on experience, I bring both technical depth and product thinking to every project. I thrive in environments where quality, clean architecture, and meaningful user experiences are the standard.</p>
        <div class="about-items">
          <div class="about-item">PHP 5.6 - 8+</div>
          <div class="about-item">Laravel 7+</div>
          <div class="about-item">CodeIgniter</div>
          <div class="about-item">MySQL, MongoDB, PostgreSQL</div>
          <div class="about-item">MVC Architecture</div>
          <div class="about-item">SOLID Principles</div>
          <div class="about-item">RESTful API Design</div>
          <div class="about-item">Payment Gateway Integration</div>
          <div class="about-item">POS Systems</div>
          <div class="about-item">Accounting Software</div>
          <div class="about-item">E-Commerce Solutions</div>
          <div class="about-item">IPTV & Streaming</div>
          <div class="about-item">Bootstrap, Material UI</div>
          <div class="about-item">React.js</div>
          <div class="about-item">Next.js</div>
          <div class="about-item">JavaScript / jQuery</div>
          <div class="about-item">Git, Linux Server & FFmpeg</div>
        </div>
        <a href="#contact" class="btn-primary">Let's Work Together →</a>
      </div>
    </div>
  </div>
</section>

<!-- SKILLS -->
<section id="skills">
  <div class="container">
    <div class="section-tag">Technical Skills</div>
    <h2 class="section-title">My <span class="gradient-text">Expertise</span></h2>
    <p class="section-desc">A comprehensive skill set covering backend, frontend, database, and DevOps technologies.</p>

    <div class="skills-layout">
      <div class="skills-col reveal">
        <div class="skill-category">
          <div class="skill-cat-title">Backend Development</div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">PHP 5.6 To 8+</span><span class="skill-pct">95%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="95"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">Laravel 7+ / CodeIgniter</span><span class="skill-pct">95%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="95"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">REST API Design</span><span class="skill-pct">92%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="92"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">Payment Integration</span><span class="skill-pct">88%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="88"></div></div>
          </div>
        </div>

        <div class="skill-category">
          <div class="skill-cat-title">Database & DevOps</div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">MySQL, MongoDB, PostgreSQL</span><span class="skill-pct">92%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="92"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">Linux (Ubuntu Server) Management</span><span class="skill-pct">82%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="82"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">Docker</span><span class="skill-pct">90%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="90"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">Git & Version Control</span><span class="skill-pct">93%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="93"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">FFmpeg, Video Transcoding / HLS (HTTP Live Streaming)</span><span class="skill-pct">60%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="60"></div></div>
          </div>
        </div>
      </div>

      <div class="skills-col reveal reveal-delay-2">
        <div class="skill-category">
          <div class="skill-cat-title">Frontend Development</div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">HTML5, CSS3, Bootstrap, Material UI</span><span class="skill-pct">88%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="88"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">JavaScript / jQuery</span><span class="skill-pct">85%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="85"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">React.js</span><span class="skill-pct">94%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="94"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">Next.js</span><span class="skill-pct">82%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="82"></div></div>
          </div>
        </div>

        <div class="skill-category">
          <div class="skill-cat-title">Specialized Systems</div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">POS / ERP Systems</span><span class="skill-pct">98%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="98"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">Accounting Systems</span><span class="skill-pct">95%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="95"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">Payment Gateway System</span><span class="skill-pct">90%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="90"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">IPTV / Streaming Platforms</span><span class="skill-pct">85%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="85"></div></div>
          </div>
          <div class="skill-bar-item">
            <div class="skill-bar-header"><span class="skill-name">E-Commerce Platforms</span><span class="skill-pct">92%</span></div>
            <div class="skill-track"><div class="skill-fill" data-width="92"></div></div>
          </div>
        </div>
      </div>
    </div>

    {{-- <div class="skill-cards-grid">
      <div class="skill-card reveal"><div class="skill-card-icon">🐘</div><div class="skill-card-name">PHP</div></div>
      <div class="skill-card reveal reveal-delay-1"><div class="skill-card-icon">⚡</div><div class="skill-card-name">Laravel</div></div>
      <div class="skill-card reveal reveal-delay-2"><div class="skill-card-icon">⚛️</div><div class="skill-card-name">React.js</div></div>
      <div class="skill-card reveal reveal-delay-3"><div class="skill-card-icon">🗄️</div><div class="skill-card-name">MySQL</div></div>
      <div class="skill-card reveal"><div class="skill-card-icon">🔗</div><div class="skill-card-name">REST API</div></div>
      <div class="skill-card reveal reveal-delay-1"><div class="skill-card-icon">💳</div><div class="skill-card-name">Payments</div></div>
      <div class="skill-card reveal reveal-delay-2"><div class="skill-card-icon">📺</div><div class="skill-card-name">IPTV</div></div>
      <div class="skill-card reveal reveal-delay-3"><div class="skill-card-icon">🐧</div><div class="skill-card-name">Linux</div></div>
      <div class="skill-card reveal"><div class="skill-card-icon">🔀</div><div class="skill-card-name">Git</div></div>
    </div> --}}
  </div>
</section>

<!-- SERVICES -->
<section id="services">
  <div class="container">
    <div class="section-tag">What I Do</div>
    <h2 class="section-title">My <span class="gradient-text">Services</span></h2>
    <p class="section-desc">End-to-end software development services tailored to meet your business needs.</p>

    <div class="services-grid">
      <div class="service-card reveal">
        <div class="service-icon">🌐</div>
        <div class="service-num">01</div>
        <div class="service-title">Custom Web Application Development</div>
        <div class="service-desc">Full-cycle custom web apps using Laravel and PHP — from architecture to deployment. Built for performance, security, and scalability.</div>
      </div>
      <div class="service-card reveal reveal-delay-1">
        <div class="service-icon">🔗</div>
        <div class="service-num">02</div>
        <div class="service-title">Laravel API Development</div>
        <div class="service-desc">RESTful API design and development with proper authentication, versioning, rate limiting, and comprehensive documentation.</div>
      </div>
      <div class="service-card reveal reveal-delay-2">
        <div class="service-icon">💳</div>
        <div class="service-num">03</div>
        <div class="service-title">Payment Gateway Integration</div>
        <div class="service-desc">Secure integration with Stripe, PayPal, SSLCommerz, bKash, Nagad, and other local & international payment gateways.</div>
      </div>
      <div class="service-card reveal">
        <div class="service-icon">🖥️</div>
        <div class="service-num">04</div>
        <div class="service-title">POS & Accounting Software</div>
        <div class="service-desc">Custom Point-of-Sale and accounting systems with inventory tracking, invoicing, financial reporting, and multi-branch support.</div>
      </div>
      <div class="service-card reveal reveal-delay-1">
        <div class="service-icon">📺</div>
        <div class="service-num">05</div>
        <div class="service-title">IPTV Platform Development</div>
        <div class="service-desc">Complete IPTV solutions including subscription management, streaming APIs, reseller panels, and billing systems.</div>
      </div>
      <div class="service-card reveal reveal-delay-2">
        <div class="service-icon">🗄️</div>
        <div class="service-num">06</div>
        <div class="service-title">Database Design & Optimization</div>
        <div class="service-desc">Efficient relational database architecture with query optimization, indexing strategies, and performance tuning for MySQL and MariaDB.</div>
      </div>
    </div>
  </div>
</section>

<!-- EXPERIENCE -->
<section id="experience">
  <div class="container">
    <div class="section-tag">Career</div>
    <h2 class="section-title">Work <span class="gradient-text">Experience</span></h2>
    <p class="section-desc">A track record of building and shipping impactful software across multiple domains.</p>

    <div class="timeline">
      <div class="timeline-item reveal">
        <div class="timeline-dot"></div>
        <div class="timeline-period">Jan 2025 — Present · 1.5 yrs</div>
        <div class="timeline-title">Software Engineer (PHP, Laravel)</div>
        <div class="timeline-company">Gamma Soft Ltd. · Dhaka, Bangladesh</div>
        <div class="timeline-desc">Lead development of enterprise-grade applications including an IPTV / OTT platform serving 20,000+ subscribers, a multi-branch POS system, payment gateway integrations, payment gateway system, Education Management System, Github, Linux (Ubuntu Server) Management. Mentor junior developers and own architecture decisions.</div>
        <div class="timeline-tags">
          <span class="timeline-tag">PHP</span>
          <span class="timeline-tag">Laravel</span>
          <span class="timeline-tag">CodeIgniter</span>
          <span class="timeline-tag">RESTful API</span>
          <span class="timeline-tag">MySQL / MongoDB</span>
          <span class="timeline-tag">React.js</span>
          <span class="timeline-tag">Next.js</span>
          <span class="timeline-tag">IPTV</span>
          <span class="timeline-tag">OTT Platfrom</span>
          <span class="timeline-tag">Payment Gateway</span>
          <span class="timeline-tag">Git</span>
          <span class="timeline-tag">Linux (Ubuntu Server)</span>
          <span class="timeline-tag">FFmpeg (Video Transcoding)</span>
        </div>
      </div>

      <div class="timeline-item reveal">
        <div class="timeline-dot"></div>
        <div class="timeline-period">Apr 2022 — Dec 2024 · 2.5+ yrs</div>
        <div class="timeline-title">PHP Laravel Developer</div>
        <div class="timeline-company">Soft Host IT · Dhaka, Bangladesh</div>
        <div class="timeline-desc">Developed and maintained PHP-based business applications, including accounting, ERP, and inventory management systems. Fixed software bugs, implemented new features, and built complex calculation and reporting modules. Led a team of 7 developers, overseeing project execution, code quality, and timely delivery of client solutions.</div>
        <div class="timeline-tags">
          <span class="timeline-tag">Laravel</span>
          <span class="timeline-tag">PHP</span>
          <span class="timeline-tag">E-Commerce</span>
          <span class="timeline-tag">Payment APIs</span>
          <span class="timeline-tag">jQuery</span>
          <span class="timeline-tag">React.js</span>
          <span class="timeline-tag">Manage Clude Servers</span>
        </div>
      </div>

      <div class="timeline-item reveal">
        <div class="timeline-dot"></div>
        <div class="timeline-period">Mar 2021 — Dec 2021 · < 1 yr</div>
        <div class="timeline-title">Junior Software Developer</div>
        <div class="timeline-company">Evna Care (Hospital) · France · Remote</div>
        <div class="timeline-desc">Worked on PHP-based web applications, MySQL database design, and frontend integration. Gained hands-on experience in the full software development lifecycle from requirements to deployment.</div>
        <div class="timeline-tags">
          <span class="timeline-tag">PHP</span>
          <span class="timeline-tag">MySQL</span>
          <span class="timeline-tag">JavaScript</span>
          <span class="timeline-tag">Bootstrap</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROJECTS -->
<section id="projects">
  <div class="container">
    <div class="section-tag">Portfolio</div>
    <h2 class="section-title">Featured <span class="gradient-text">Projects</span></h2>
    <p class="section-desc">A selection of real-world applications built with modern technologies and best practices.</p>

    <div class="projects-grid">
      <div class="project-card reveal">
        <div class="project-img" style="background: linear-gradient(135deg, #0f2027, #203a43);">
          <div class="project-img-inner">🖥️</div>
          <div class="proj-overlay"></div>
        </div>
        <div class="project-body">
          <div class="project-category">Business Software</div>
          <div class="project-title">POS Management System</div>
          <div class="project-desc">A full-featured Point of Sale system with inventory management, sales reporting, multi-branch support, and barcode scanning.</div>
          <div class="project-techs">
            <span class="tech-badge">Laravel</span>
            <span class="tech-badge">PHP</span>
            <span class="tech-badge">MySQL</span>
            <span class="tech-badge">jQuery</span>
          </div>
          <div class="project-links">
            <a href="#" class="proj-btn live">🔗 Live Demo</a>
            {{-- <a href="#" class="proj-btn">⚡ GitHub</a> --}}
          </div>
        </div>
      </div>

      <div class="project-card reveal reveal-delay-1">
        <div class="project-img" style="background: linear-gradient(135deg, #0d1b2a, #1b263b);">
          <div class="project-img-inner">🛍️</div>
          <div class="proj-overlay"></div>
        </div>
        <div class="project-body">
          <div class="project-category">E-Commerce</div>
          <div class="project-title">E-Commerce Platform</div>
          <div class="project-desc">Multi-vendor e-commerce platform with product management, cart, order tracking, and integrated payment gateways.</div>
          <div class="project-techs">
            <span class="tech-badge">Laravel</span>
            <span class="tech-badge">React.js</span>
            <span class="tech-badge">MySQL</span>
            <span class="tech-badge">Stripe</span>
          </div>
          <div class="project-links">
            <a href="#" class="proj-btn live">🔗 Live Demo</a>
            {{-- <a href="#" class="proj-btn">⚡ GitHub</a> --}}
          </div>
        </div>
      </div>

      <div class="project-card reveal reveal-delay-2">
        <div class="project-img" style="background: linear-gradient(135deg, #0f0c29, #302b63);">
          <div class="project-img-inner">📊</div>
          <div class="proj-overlay"></div>
        </div>
        <div class="project-body">
          <div class="project-category">Finance</div>
          <div class="project-title">Accounting Management System</div>
          <div class="project-desc">Complete accounting solution with double-entry bookkeeping, invoicing, expense tracking, and financial reports.</div>
          <div class="project-techs">
            <span class="tech-badge">Laravel</span>
            <span class="tech-badge">PHP</span>
            <span class="tech-badge">MySQL</span>
          </div>
          <div class="project-links">
            <a href="#" class="proj-btn live">🔗 Live Demo</a>
            {{-- <a href="#" class="proj-btn">⚡ GitHub</a> --}}
          </div>
        </div>
      </div>

      <div class="project-card reveal">
        <div class="project-img" style="background: linear-gradient(135deg, #0a0a0a, #1a0530);">
          <div class="project-img-inner">📺</div>
          <div class="proj-overlay"></div>
        </div>
        <div class="project-body">
          <div class="project-category">Streaming</div>
          <div class="project-title">IPTV / OTT Streaming Platform</div>
          <div class="project-desc">End-to-end IPTV platform with user subscription management, reseller system, billing, and live stream delivery API.</div>
          <div class="project-techs">
            <span class="tech-badge">Laravel</span>
            <span class="tech-badge">REST API</span>
            <span class="tech-badge">MySQL, MongoDB</span>
            <span class="tech-badge">React.js</span>
            <span class="tech-badge">FFmpeg</span>
            <span class="tech-badge">Kotlin / Jetpack Compose</span>
          </div>
          <div class="project-links">
            <a target="_blank" href="https://www.gammaflix.com" class="proj-btn live">🔗 Live Demo</a>
            {{-- <a href="#" class="proj-btn">⚡ GitHub</a> --}}
          </div>
        </div>
      </div>

      <div class="project-card reveal reveal-delay-1">
        <div class="project-img" style="background: linear-gradient(135deg, #0b3d2e, #0d5c3a);">
          <div class="project-img-inner">💳</div>
          <div class="proj-overlay"></div>
        </div>
        <div class="project-body">
          <div class="project-category">Fintech</div>
          <div class="project-title">Payment Gateway API Integration</div>
          <div class="project-desc">Unified payment API layer integrating multiple gateways — bKash, Nagad, EPS, TeleCash — with webhook handling and reconciliation.</div>
          <div class="project-techs">
            <span class="tech-badge">Laravel</span>
            <span class="tech-badge">REST API</span>
            <span class="tech-badge">bKash</span>
            <span class="tech-badge">TeleCash</span>
            <span class="tech-badge">EPS</span>
            <span class="tech-badge">Nagad</span>
          </div>
          <div class="project-links">
            <a href="#" class="proj-btn live">🔗 Live Demo</a>
            {{-- <a href="#" class="proj-btn">⚡ GitHub</a> --}}
          </div>
        </div>
      </div>

      <div class="project-card reveal reveal-delay-2">
        <div class="project-img" style="background: linear-gradient(135deg, #1a1a2e, #16213e);">
          <div class="project-img-inner">📦</div>
          <div class="proj-overlay"></div>
        </div>
        <div class="project-body">
          <div class="project-category">Operations</div>
          <div class="project-title">Inventory Management System</div>
          <div class="project-desc">Warehouse and inventory management with stock tracking, purchase orders, supplier management, and real-time alerts.</div>
          <div class="project-techs">
            <span class="tech-badge">Laravel</span>
            <span class="tech-badge">PHP</span>
            <span class="tech-badge">MySQL</span>
            <span class="tech-badge">Bootstrap</span>
          </div>
          <div class="project-links">
            <a href="#" class="proj-btn live">🔗 Live Demo</a>
            {{-- <a href="#" class="proj-btn">⚡ GitHub</a> --}}
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- <!-- TESTIMONIALS -->
<section id="testimonials">
  <div class="container">
    <div class="section-tag">Social Proof</div>
    <h2 class="section-title">Client <span class="gradient-text">Testimonials</span></h2>
    <p class="section-desc">What clients say about working with me on their projects.</p>

    <div class="testimonials-grid">
      <div class="testimonial-card reveal">
        <div class="testimonial-quote">"</div>
        <p class="testimonial-text">Zillur delivered our IPTV platform ahead of schedule and exceeded every requirement. His API design is clean, well-documented, and the panel has been rock-solid since launch.</p>
        <div class="testimonial-author">
          <div class="author-avatar">AR</div>
          <div>
            <div class="author-name">Ahmed Reza</div>
            <div class="author-role">CEO, StreamBD</div>
            <div class="stars">★★★★★</div>
          </div>
        </div>
      </div>

      <div class="testimonial-card reveal reveal-delay-1">
        <div class="testimonial-quote">"</div>
        <p class="testimonial-text">The POS system Zillur built handles our 5 branches flawlessly. Real-time inventory sync, smooth billing, and the reporting dashboard is exactly what we needed.</p>
        <div class="testimonial-author">
          <div class="author-avatar">MH</div>
          <div>
            <div class="author-name">Mohammad Hasan</div>
            <div class="author-role">Owner, RetailChain BD</div>
            <div class="stars">★★★★★</div>
          </div>
        </div>
      </div>

      <div class="testimonial-card reveal reveal-delay-2">
        <div class="testimonial-quote">"</div>
        <p class="testimonial-text">Our payment gateway integration with bKash and Stripe was seamless. Zillur handled all the edge cases, webhook security, and we haven't had a single issue in over a year.</p>
        <div class="testimonial-author">
          <div class="author-avatar">SK</div>
          <div>
            <div class="author-name">Sakib Khan</div>
            <div class="author-role">CTO, FinTech Startup</div>
            <div class="stars">★★★★★</div>
          </div>
        </div>
      </div>

      <div class="testimonial-card reveal">
        <div class="testimonial-quote">"</div>
        <p class="testimonial-text">Best developer I've worked with on Fiverr. Delivered a complete e-commerce platform with multi-vendor support. Very responsive, clean code, and great communication throughout.</p>
        <div class="testimonial-author">
          <div class="author-avatar">JD</div>
          <div>
            <div class="author-name">James Doe</div>
            <div class="author-role">Entrepreneur, UK</div>
            <div class="stars">★★★★★</div>
          </div>
        </div>
      </div>

      <div class="testimonial-card reveal reveal-delay-1">
        <div class="testimonial-quote">"</div>
        <p class="testimonial-text">Zillur's accounting system saved us from months of manual work. The double-entry engine is accurate, and his support has been outstanding post-launch.</p>
        <div class="testimonial-author">
          <div class="author-avatar">FS</div>
          <div>
            <div class="author-name">Farhan Sultana</div>
            <div class="author-role">CFO, SME Corp BD</div>
            <div class="stars">★★★★★</div>
          </div>
        </div>
      </div>

      <div class="testimonial-card reveal reveal-delay-2">
        <div class="testimonial-quote">"</div>
        <p class="testimonial-text">Hired for a critical refactor of our legacy PHP app to Laravel. The migration was smooth, performance improved 3x, and the codebase is now a joy to maintain.</p>
        <div class="testimonial-author">
          <div class="author-avatar">TM</div>
          <div>
            <div class="author-name">Tarek Mahmud</div>
            <div class="author-role">Head of Engineering</div>
            <div class="stars">★★★★★</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section id="stats">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-card reveal">
        <div class="stat-big">5+</div>
        <div class="stat-text">Years of Experience</div>
      </div>
      <div class="stat-card reveal reveal-delay-1">
        <div class="stat-big">50+</div>
        <div class="stat-text">Completed Projects</div>
      </div>
      <div class="stat-card reveal reveal-delay-2">
        <div class="stat-big">30+</div>
        <div class="stat-text">Happy Clients</div>
      </div>
      <div class="stat-card reveal reveal-delay-3">
        <div class="stat-big">100%</div>
        <div class="stat-text">Client Satisfaction</div>
      </div>
    </div>
  </div>
</section> --}}

<!-- CONTACT -->
<section id="contact">
  <div class="container">
    <div class="section-tag">Get In Touch</div>
    <h2 class="section-title">Let's Build Something <span class="gradient-text">Together</span></h2>

    <div class="contact-layout">
      <div class="contact-info reveal">
        <p class="contact-intro">Have a project in mind or need a Laravel expert for your team? I'd love to hear from you. Reach out through any of the channels below.</p>

        <div class="contact-links">
          <a href="mailto:zillur.web@gmail.com" class="contact-link">
            <div class="contact-link-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1zm13 2.383-4.708 2.825L15 11.105zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741M1 11.105l4.708-2.897L1 5.383z"/>
              </svg>
            </div>
            <div>
              <div class="contact-link-text">zillur.web@gmail.com</div>
              <div class="contact-link-label">Email</div>
            </div>
          </a>
          <a href="https://wa.me/8801724343698" class="contact-link" target="_blank">
            <div class="contact-link-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                <path d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232"/>
              </svg>
            </div>
            <div>
              <div class="contact-link-text">+880 17-2434-3609</div>
              <div class="contact-link-label">WhatsApp</div>
            </div>
          </a>
          <a href="https://linkedin.com/in/zillur-rahman-22bb01185" class="contact-link" target="_blank">
            <div class="contact-link-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-linkedin" viewBox="0 0 16 16">
                <path d="M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854zm4.943 12.248V6.169H2.542v7.225zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248S2.4 3.226 2.4 3.934c0 .694.521 1.248 1.327 1.248zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016l.016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225z"/>
              </svg>
            </div>
            <div>
              <div class="contact-link-text">linkedin.com/in/zillur-rahman-22bb01185</div>
              <div class="contact-link-label">LinkedIn</div>
            </div>
          </a>
          <a href="https://github.com/zillur-web" class="contact-link" target="_blank">
            <div class="contact-link-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-github" viewBox="0 0 16 16">
                <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27s1.36.09 2 .27c1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8"/>
              </svg>
            </div>
            <div>
              <div class="contact-link-text">github.com/zillur-web</div>
              <div class="contact-link-label">GitHub</div>
            </div>
          </a>
        </div>
      </div>

      <div class="contact-form reveal reveal-delay-2">
        <form id="contactForm">

          <div class="form-row">
            <div class="form-group">
              <label class="form-label">// name</label>
              <input type="text" name="name" class="form-input" placeholder="John Doe" required>
            </div>

            <div class="form-group">
              <label class="form-label">// email</label>
              <input type="email" name="email" class="form-input" placeholder="john@example.com" required>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">// subject</label>
            <input type="text" name="subject" class="form-input" placeholder="Project Inquiry" required>
          </div>

          <div class="form-group">
            <label class="form-label">// service</label>
            <select name="service" class="form-input form-select">
                <option value="">Select a service...</option>
                <option>Custom Web Application</option>
                <option>Laravel API Development</option>
                <option>Payment Gateway Integration</option>
                <option>POS / Accounting System</option>
                <option>IPTV Platform</option>
                <option>Other</option>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">// message</label>
            <textarea name="message" class="form-textarea"
                placeholder="Tell me about your project, goals, and timeline..."
                required></textarea>
          </div>

          <button type="submit" class="btn-submit">
            <span>Send Message</span> →
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection

@push('scripts')
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <script>
    $('#contactForm').on('submit', function(e) {

        e.preventDefault();

        let btn = $('.btn-submit');

        btn.prop('disabled', true);

        $.ajax({
            url: "{{ route('contact.send') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                name: $('input[name="name"]').val(),
                email: $('input[name="email"]').val(),
                subject: $('input[name="subject"]').val(),
                service: $('select[name="service"]').val(),
                message: $('textarea[name="message"]').val()
            },
            success: function(response) {

                alert(response.message);

                $('#contactForm')[0].reset();

                btn.prop('disabled', false);
            },
            error: function(xhr) {

                alert(xhr.responseJSON.message ?? 'Something went wrong');

                btn.prop('disabled', false);
            }
        });

    });
  </script>
@endpush