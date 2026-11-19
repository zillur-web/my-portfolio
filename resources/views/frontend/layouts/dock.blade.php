@php
    $whatsapp = $site['whatsapp_url'] ?? '';
    if ($whatsapp !== '' && ! str_contains($whatsapp, 'text=')) {
        $whatsapp .= (str_contains($whatsapp, '?') ? '&' : '?').'text='.rawurlencode('Hi, I would like to talk about a project.');
    }
    $quote = route('home').'#contact';
    $email = $site['email'] ?? '';
@endphp
<aside class="action-dock" aria-label="Contact actions">
    <a class="dock-start" href="{{ $email !== '' ? 'mailto:'.$email.'?subject='.rawurlencode('New project') : $quote }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.4 11.2 20.2 3.7c.7-.3 1.4.4 1.1 1.1l-4.4 15.4c-.3.9-1.4 1-2 .3l-3.4-4.3-4.4 2c-.8.4-1.7-.5-1.3-1.3l2-4.3-4.3-3c-.7-.5-.5-1.6.3-1.9z"/></svg>
        <span>Let's Start</span>
    </a>
    <div class="dock-panel">
        <div class="dock-panel-inner">
            @if ($whatsapp !== '')
                <a class="dock-row" href="{{ $whatsapp }}" target="_blank" rel="noopener">
                    <span class="dock-label">Chat on WhatsApp</span>
                    <span class="dock-icon dock-wa" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2C6.58 2 2.15 6.4 2.15 11.83c0 1.74.46 3.44 1.34 4.94L2 22l5.39-1.4a10 10 0 0 0 4.65 1.18h.01c5.46 0 9.89-4.4 9.89-9.83C21.94 6.4 17.5 2 12.04 2zm5.76 13.95c-.24.68-1.4 1.3-1.94 1.38-.5.07-1.12.1-1.81-.11-.41-.13-.95-.31-1.63-.61-2.87-1.24-4.74-4.14-4.88-4.33-.14-.2-1.15-1.53-1.15-2.92s.73-2.07 1-2.35c.24-.28.64-.41.85-.41h.61c.2 0 .46-.07.72.55.27.64.9 2.2.98 2.36.08.16.13.35.03.56-.1.2-.15.33-.3.51-.14.17-.31.38-.44.51-.15.14-.3.3-.13.58.17.28.76 1.25 1.63 2.03 1.12 1 2.06 1.31 2.35 1.46.29.14.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.65-.14.26.1 1.67.79 1.96.93.28.14.47.21.54.33.07.12.07.7-.17 1.38z"/></svg>
                    </span>
                </a>
            @endif
            <a class="dock-row" href="{{ $quote }}">
                <span class="dock-label">Get a Quote</span>
                <span class="dock-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3.5h7l5 5V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1z"/><path d="M14 3.5V9h5"/><path d="M9 13h6"/><path d="M9 17h3"/></svg>
                </span>
            </a>
            <div class="dock-social">
        @if (! empty($site['github_url']))
            <a href="{{ $site['github_url'] }}" target="_blank" rel="noopener" aria-label="GitHub">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.58 2 12.26c0 4.52 2.87 8.35 6.84 9.71.5.1.68-.22.68-.49 0-.24-.01-.87-.01-1.71-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.5-1.11-1.5-.91-.64.07-.63.07-.63 1 .07 1.53 1.06 1.53 1.06.9 1.57 2.36 1.12 2.94.86.09-.67.35-1.12.63-1.38-2.22-.26-4.55-1.14-4.55-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.32.1-2.75 0 0 .84-.27 2.75 1.05a9.3 9.3 0 0 1 5 0c1.91-1.32 2.75-1.05 2.75-1.05.55 1.43.2 2.49.1 2.75.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.8-4.57 5.06.36.32.68.94.68 1.9 0 1.38-.01 2.49-.01 2.83 0 .27.18.6.69.49A10.04 10.04 0 0 0 22 12.26C22 6.58 17.52 2 12 2z"/></svg>
            </a>
        @endif
        @if (! empty($site['linkedin_url']))
            <a href="{{ $site['linkedin_url'] }}" target="_blank" rel="noopener" aria-label="LinkedIn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M6.5 9H4V20h2.5V9zM5.2 3.5A1.6 1.6 0 1 0 5.2 6.7 1.6 1.6 0 0 0 5.2 3.5zM20 20h-2.5v-5.6c0-1.6-.6-2.6-2-2.6-1 0-1.6.7-1.9 1.4-.1.2-.1.6-.1.9V20H11V9h2.4v1.5c.4-.7 1.3-1.8 3.2-1.8 2.3 0 4 1.5 4 4.8V20z"/></svg>
            </a>
        @endif
        @if ($email !== '')
            <a href="mailto:{{ $email }}" aria-label="Email">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="M4 7l8 6 8-6"/></svg>
            </a>
        @endif
            </div>
        </div>
    </div>
</aside>
<script>
    (function () {
        var dock = document.querySelector('.action-dock');
        if (!dock || !window.matchMedia('(hover: none)').matches) {
            return;
        }
        var start = dock.querySelector('.dock-start');
        if (!start) {
            return;
        }
        start.addEventListener('click', function (event) {
            if (!dock.classList.contains('is-open')) {
                event.preventDefault();
                dock.classList.add('is-open');
            }
        });
        document.addEventListener('click', function (event) {
            if (!dock.contains(event.target)) {
                dock.classList.remove('is-open');
            }
        });
    })();
</script>
