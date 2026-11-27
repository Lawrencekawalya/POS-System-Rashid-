{{-- Palace Hotel crown, the same artwork as the landing page card. Keeps its gold colours whatever text colour is set. --}}
@php($id = 'crown-'.\Illuminate\Support\Str::random(6))
<svg xmlns="http://www.w3.org/2000/svg" viewBox="145 41 210 210" role="img" aria-label="Palace Hotel" {{ $attributes }}>
    <defs>
        <linearGradient id="{{ $id }}-gold" x1="250" y1="80" x2="250" y2="180" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#E5C167" />
            <stop offset="30%" stop-color="#F9E076" />
            <stop offset="60%" stop-color="#D4AF37" />
            <stop offset="100%" stop-color="#8A6D3B" />
        </linearGradient>
        <linearGradient id="{{ $id }}-base" x1="250" y1="150" x2="250" y2="185" gradientUnits="userSpaceOnUse">
            <stop offset="0%" stop-color="#F9E076" />
            <stop offset="100%" stop-color="#8A6D3B" />
        </linearGradient>
    </defs>
    <g transform="translate(0, 10)">
        <path d="M185 155 C185 155 200 175 250 175 C300 175 315 155 315 155 L345 105 L295 140 L250 85 L205 140 L155 105 Z"
            fill="url(#{{ $id }}-gold)" stroke="#A67C00" stroke-width="1" />
        <path d="M185 155 C185 155 200 178 250 178 C300 178 315 155 315 155 L315 182 C315 182 300 195 250 195 C200 195 185 182 185 182 Z"
            fill="url(#{{ $id }}-base)" stroke="#8A6D3B" stroke-width="1" />
        <circle cx="155" cy="105" r="9" fill="#E5C167" stroke="#8A6D3B" stroke-width="1.5" />
        <circle cx="205" cy="140" r="6" fill="#E5C167" stroke="#8A6D3B" stroke-width="1.5" />
        <circle cx="250" cy="85" r="10" fill="#F9E076" stroke="#8A6D3B" stroke-width="1.5" />
        <circle cx="295" cy="140" r="6" fill="#E5C167" stroke="#8A6D3B" stroke-width="1.5" />
        <circle cx="345" cy="105" r="9" fill="#E5C167" stroke="#8A6D3B" stroke-width="1.5" />
    </g>
</svg>
