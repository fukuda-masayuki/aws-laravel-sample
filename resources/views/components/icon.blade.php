@props(['name'])
<svg aria-hidden="true" {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
    @switch($name)
        @case('mail') <rect x="2.5" y="4.5" width="19" height="15" rx="3"/><path d="m3 6 9 7 9-7"/> @break
        @case('lock') <rect x="4.5" y="10" width="15" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v1.5"/> @break
        @case('eye') <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="slash" d="m3 3 18 18"/> @break
        @case('arrow') <path d="M4 12h16m-6-6 6 6-6 6"/> @break
        @case('search') <circle cx="10.5" cy="10.5" r="7"/><path d="m16 16 5 5"/> @break
        @case('customers') <path d="M3 21V5a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v16m0-13h3a2 2 0 0 1 2 2v11M2 21h20M7 7h1m3 0h1m-5 4h1m3 0h1m-4 10v-5h3v5"/> @break
        @case('accounts') <circle cx="9" cy="8" r="4"/><path d="M2 20v-1a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v1m0-16a4 4 0 0 1 0 8m2 2a5 5 0 0 1 4 5v1"/> @break
        @case('logout') <path d="M11 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h6m-1-8h11m-4-4 4 4-4 4"/> @break
        @case('back') <path d="m15 6-6 6 6 6"/> @break
        @case('next') <path d="m9 6 6 6-6 6"/> @break
        @case('down') <path d="m6 9 6 6 6-6"/> @break
    @endswitch
</svg>
