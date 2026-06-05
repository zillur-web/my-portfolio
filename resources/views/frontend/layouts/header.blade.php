<nav id="navbar">
   <a href="{{ route('home') }}" class="nav-logo">ZR.</a>
   <ul class="nav-links">
      <li><a href="#about">About</a></li>
      <li><a href="#skills">Skills</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#projects">Projects</a></li>
      <li><a href="#experience">Experience</a></li>
      <li><a href="#contact" class="nav-cta">Hire Me</a></li>
   </ul>
   <button class="hamburger" onclick="toggleMenu()" aria-label="Menu">
      <span></span><span></span><span></span>
   </button>
</nav>

<div class="mobile-menu" id="mobileMenu">
   <a href="#about" onclick="closeMenu()">About</a>
   <a href="#skills" onclick="closeMenu()">Skills</a>
   <a href="#services" onclick="closeMenu()">Services</a>
   <a href="#projects" onclick="closeMenu()">Projects</a>
   <a href="#experience" onclick="closeMenu()">Experience</a>
   <a href="#testimonials" onclick="closeMenu()">Testimonials</a>
   <a href="#contact" onclick="closeMenu()">Contact</a>
</div>
