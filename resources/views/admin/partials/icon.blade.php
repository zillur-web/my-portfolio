<svg class="ico" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
@switch($name)
    @case('chart')
        <path d="M4 19V5"/><path d="M4 19h16"/><path d="M8 16v-5"/><path d="M12 16V8"/><path d="M16 16v-3"/>
        @break
    @case('type')
        <path d="M5 6h14"/><path d="M12 6v12"/><path d="M8 18h8"/>
        @break
    @case('grid')
        <rect x="4" y="4" width="6.5" height="6.5" rx="1.2"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.2"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.2"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.2"/>
        @break
    @case('folder')
        <path d="M4 7.5A1.5 1.5 0 0 1 5.5 6H10l1.5 2H18.5A1.5 1.5 0 0 1 20 9.5v7A1.5 1.5 0 0 1 18.5 18h-13A1.5 1.5 0 0 1 4 16.5v-9z"/>
        @break
    @case('briefcase')
        <rect x="3" y="7" width="18" height="12" rx="2"/><path d="M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7"/><path d="M3 12h18"/>
        @break
    @case('spark')
        <path d="M12 3l1.6 5.2L19 10l-5.4 1.8L12 17l-1.6-5.2L5 10l5.4-1.8L12 3z"/>
        @break
    @case('mail')
        <rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="M4 7l8 6 8-6"/>
        @break
    @case('external')
        <path d="M14 5h5v5"/><path d="M19 5l-8 8"/><path d="M17 13.5V18a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h4.5"/>
        @break
    @case('logout')
        <path d="M10 7V5a1 1 0 0 1 1-1h7v16h-7a1 1 0 0 1-1-1v-2"/><path d="M4 12h10"/><path d="M11 9l3 3-3 3"/>
        @break
    @case('plus')
        <path d="M12 5v14M5 12h14"/>
        @break
    @case('pencil')
        <path d="M4 20h4l10.2-10.2a1.8 1.8 0 0 0 0-2.6l-1.4-1.4a1.8 1.8 0 0 0-2.6 0L4 16v4z"/><path d="M13 6.5l4.5 4.5"/>
        @break
    @case('trash')
        <path d="M5 7h14"/><path d="M9 7V5h6v2"/><path d="M8 7l.8 12h6.4L16 7"/>
        @break
    @case('check')
        <path d="M5 12.5l4.2 4.2L19 7"/>
        @break
    @case('x')
        <path d="M6 6l12 12M18 6L6 18"/>
        @break
    @case('eye')
        <path d="M2.5 12S6 6.5 12 6.5 21.5 12 21.5 12 18 17.5 12 17.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.5"/>
        @break
    @case('inbox')
        <path d="M4 13l2.2-7h11.6L20 13"/><path d="M4 13v5h16v-5"/><path d="M4 13h4.2a2 2 0 0 0 1.8 1.2h4a2 2 0 0 0 1.8-1.2H20"/>
        @break
    @case('note')
        <path d="M7 3.5h7l5 5V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1z"/><path d="M14 3.5V9h5"/><path d="M9 13h6"/><path d="M9 17h4"/>
        @break
    @case('wrench')
        <path d="M14.5 6.5a3.5 3.5 0 0 0-4.9 4.1L4 16.2 7.8 20l5.6-5.6a3.5 3.5 0 0 0 4.1-4.9L15 12l-3-3 2.5-2.5z"/>
        @break
    @case('login')
        <path d="M14 7V5a1 1 0 0 0-1-1H6v16h7a1 1 0 0 0 1-1v-2"/><path d="M10 12h10"/><path d="M17 9l3 3-3 3"/>
        @break
@endswitch
</svg>
