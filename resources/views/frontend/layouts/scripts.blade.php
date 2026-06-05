<script src="{{ asset('assets/frontend/scripts.js') }}"></script>

<script type="application/ld+json">
   {
      "@context": "https://schema.org",
      "@type": "Person",
      "name": "Zillur Rahman",
      "url": "https://zillurweb.com",
      "image": "{{ asset('assets/frontend/images/me.png') }}",
      "jobTitle": "Software Engineer (PHP, Laravel)",
      "description": "Hire a Laravel & PHP engineer for powerful web apps. From secure IPTV streaming to E-Commerce POS synchronization and REST APIs, let's solve your tough tech problems.",
      "sameAs": [
            "https://www.linkedin.com/in/zillur-rahman-22bb01185",
            "https://x.com/zillur_web",
            "https://github.com/zillur-web"
            "https://www.instagram.com/web.zillur"
      ]
   }
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-G0049ERDJT"></script>
<script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());

   gtag('config', 'G-G0049ERDJT');
</script>

@stack('scripts')