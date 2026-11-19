<nav id="navbar">
   <a href="{{ route('home') }}" class="nav-logo">
      @if ($editing ?? false)
         <span class="live-field" contenteditable="true" spellcheck="false" data-key="logo_text">{{ $site['logo_text'] ?? 'ZR.' }}</span>
      @else
         {{ $site['logo_text'] ?? 'ZR.' }}
      @endif
   </a>
   <ul class="nav-links">
      <li><a href="{{ route('home') }}#about">About</a></li>
      <li><a href="{{ route('home') }}#skills">Skills</a></li>
      <li><a href="{{ route('home') }}#services">Services</a></li>
      <li><a href="{{ route('home') }}#projects">Projects</a></li>
      <li><a href="{{ route('home') }}#experience">Experience</a></li>
      <li><a href="{{ route('blog.index') }}">Blog</a></li>
      <li><a href="{{ route('home') }}#contact" class="nav-cta">Hire me</a></li>
   </ul>
   <button class="hamburger" onclick="toggleMenu()" aria-label="Menu">
      <span></span><span></span><span></span>
   </button>
</nav>

<div class="mobile-menu" id="mobileMenu">
   <a href="{{ route('home') }}#about" onclick="closeMenu()">About</a>
   <a href="{{ route('home') }}#skills" onclick="closeMenu()">Skills</a>
   <a href="{{ route('home') }}#services" onclick="closeMenu()">Services</a>
   <a href="{{ route('home') }}#projects" onclick="closeMenu()">Projects</a>
   <a href="{{ route('home') }}#experience" onclick="closeMenu()">Experience</a>
   <a href="{{ route('blog.index') }}" onclick="closeMenu()">Blog</a>
   <a href="{{ route('home') }}#contact" onclick="closeMenu()">Contact</a>
</div>
