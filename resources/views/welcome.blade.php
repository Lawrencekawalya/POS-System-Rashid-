<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Palace Hotel POS</title>

    <meta name="description" content="Palace Hotel POS - Efficient Sales and Inventory Management">

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Palace Hotel POS">
    <meta property="og:description" content="Palace Hotel POS System">
    <meta property="og:image" content="{{ asset('images/og-share.png') }}">
    <meta property="fb:app_id" content="4402626620054118" />

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    @vite('resources/css/app.css')
    @fluxAppearance
</head>

<body class="flex min-h-screen flex-col items-center bg-[#FDFDFC] p-6 text-[#1b1b18] lg:justify-center lg:p-8 dark:bg-[#0a0a0a]">
    <header class="mb-6 w-full max-w-[335px] text-sm lg:max-w-4xl">
        <nav class="flex items-center justify-end gap-4">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('dashboard') : route('pos.index') }}"
                    class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]">
                    {{ auth()->user()->isAdmin() ? 'Dashboard' : 'POS' }}
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]">
                    Log in
                </a>
            @endauth
        </nav>
    </header>

    <div class="flex w-full items-center justify-center opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0">
        <main class="flex w-full max-w-[335px] flex-col-reverse lg:max-w-4xl lg:flex-row">

            <div class="flex-1 rounded-ee-lg rounded-es-lg bg-white p-6 pb-8 text-[13px] leading-[20px] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:rounded-ss-lg lg:rounded-ee-none lg:px-14 lg:py-10 dark:bg-[#161615] dark:text-[#EDEDEC] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">

                <h1 class="mb-2 text-2xl font-medium lg:text-3xl">APPLIED SYNTAX LIMITED</h1>

                <p>
                    We develop custom systems that streamline operations, enhance productivity, and bring your digital visions to life.
                </p>

                <div class="my-5 border-t border-[#e3e3e0] dark:border-[#3E3E3A]"></div>

                <div class="space-y-2 text-sm">
                    <p class="flex flex-wrap items-center gap-2">
                        <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Inquiries:</span>
                        <a href="mailto:appliedsyntax@gmail.com?subject=Website%20Inquiry&body=I%27m%20interested%20in%20your%20services"
                            class="text-[#f53003] hover:underline dark:text-[#FF4433]">
                            appliedsyntax@gmail.com
                        </a>
                    </p>
                </div>

                <ul class="mt-5 flex flex-wrap gap-3 text-sm leading-normal">
                    @foreach ([
                        ['number' => '256778864614', 'label' => 'WhatsApp Dev'],
                        ['number' => '256771654620', 'label' => 'WhatsApp Director'],
                    ] as $contact)
                        <li>
                            <a href="https://wa.me/{{ $contact['number'] }}?text=Hello%20Applied%20Syntax%20Team%2C%20I%27m%20interested%20in%20your%20services."
                                target="_blank" rel="noopener"
                                class="flex items-center gap-2 rounded-sm bg-[#25D366] px-6 py-2 text-sm leading-normal text-white transition-colors duration-200 hover:bg-[#128C7E]">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M19.077 4.928C17.191 3.041 14.683 2 12.006 2 6.798 2 2.548 6.193 2.54 11.393c-.003 1.747.456 3.458 1.328 4.985L2.25 21.75l5.4-1.594c1.477.821 3.146 1.256 4.857 1.258h.004c5.199 0 9.459-4.195 9.467-9.396.004-2.51-.972-4.874-2.861-6.762zM12.02 20.166h-.003c-1.507-.001-2.986-.406-4.277-1.171l-.307-.183-3.206.947.957-3.126-.199-.318c-.827-1.323-1.264-2.85-1.262-4.416.007-4.326 3.528-7.842 7.869-7.842 2.098 0 4.073.819 5.557 2.305 1.485 1.486 2.303 3.46 2.299 5.558-.006 4.327-3.527 7.842-7.858 7.842zm4.303-5.868c-.236-.118-1.395-.688-1.611-.767-.216-.078-.373-.118-.53.118-.157.236-.61.767-.748.924-.138.157-.276.177-.512.059-.945-.443-1.562-.79-2.2-1.334-.165-.14-.312-.292-.448-.454.236-.157.425-.346.595-.548.1-.12.183-.251.25-.392.022-.042.038-.086.046-.131.008-.045.008-.091 0-.137-.017-.09-.306-1.405-.416-1.92-.055-.255-.162-.15-.357-.153h-.482c-.179 0-.435.062-.663.31-.197.22-.61.596-.61 1.454 0 .858.625 1.687.712 1.804.087.117 1.211 1.851 2.934 2.596.41.177.73.283.979.362.411.131.785.113 1.081.069.33-.05 1.016-.415 1.159-.816.144-.401.144-.745.101-.816-.043-.07-.157-.118-.332-.194z" />
                                </svg>
                                <span>{{ $contact['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="relative -mb-px aspect-[25/18] w-full shrink-0 overflow-hidden rounded-t-lg bg-white lg:-ms-px lg:mb-0 lg:aspect-auto lg:w-[438px] lg:rounded-t-none lg:rounded-e-lg! dark:bg-[#1D0002]">

                <svg viewBox="0 70 500 360" preserveAspectRatio="xMidYMid meet" class="h-full w-full" xmlns="http://www.w3.org/2000/svg"
                    role="img" aria-label="Palace Hotel, Booma Grounds - Mbarara">
                    <rect width="500" height="440" fill="white" class="dark:fill-[#1D0002]" />

                    <defs>
                        <linearGradient id="crownGold" x1="250" y1="80" x2="250" y2="180" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#E5C167" />
                            <stop offset="30%" stop-color="#F9E076" />
                            <stop offset="60%" stop-color="#D4AF37" />
                            <stop offset="100%" stop-color="#8A6D3B" />
                        </linearGradient>
                        <linearGradient id="baseGold" x1="250" y1="150" x2="250" y2="185" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#F9E076" />
                            <stop offset="100%" stop-color="#8A6D3B" />
                        </linearGradient>
                    </defs>

                    <g transform="translate(0, 10)">
                        <path d="M210 130 L225 100 L240 135 L260 100 L275 135 L290 100 L305 135" stroke="#B8860B"
                            stroke-width="1" fill="none" opacity="0.3" class="dark:opacity-20" />

                        <path d="M185 155 C185 155 200 175 250 175 C300 175 315 155 315 155 L345 105 L295 140 L250 85 L205 140 L155 105 Z"
                            fill="url(#crownGold)" stroke="#A67C00" stroke-width="0.5" class="dark:stroke-[#E5C167]" />

                        <path d="M185 155 C185 155 200 178 250 178 C300 178 315 155 315 155 L315 182 C315 182 300 195 250 195 C200 195 185 182 185 182 Z"
                            fill="url(#baseGold)" stroke="#8A6D3B" stroke-width="0.5" class="dark:stroke-[#E5C167]" />

                        <circle cx="155" cy="105" r="7" fill="#E5C167" stroke="#8A6D3B" class="dark:stroke-[#F9E076]" />
                        <circle cx="205" cy="140" r="5" fill="#E5C167" stroke="#8A6D3B" class="dark:stroke-[#F9E076]" />
                        <circle cx="250" cy="85" r="8" fill="#F9E076" stroke="#8A6D3B" class="dark:stroke-[#F9E076]" />
                        <circle cx="295" cy="140" r="5" fill="#E5C167" stroke="#8A6D3B" class="dark:stroke-[#F9E076]" />
                        <circle cx="345" cy="105" r="7" fill="#E5C167" stroke="#8A6D3B" class="dark:stroke-[#F9E076]" />
                    </g>

                    <text x="250" y="255" text-anchor="middle" font-family="Georgia, serif" font-size="44"
                        font-weight="bold" fill="#C62828" letter-spacing="1" class="dark:fill-white">PALACE HOTEL</text>
                    <rect x="65" y="268" width="370" height="1.5" fill="#C62828" opacity="0.6" class="dark:fill-white dark:opacity-30" />

                    <g font-family="Arial, sans-serif" text-anchor="middle">
                        <text x="250" y="315" font-size="28" font-weight="bold" fill="#634806" class="dark:fill-[#E5C167]">Booma Grounds - Mbarara</text>
                        <text x="250" y="348" font-size="19" font-weight="bold" fill="#634806" class="dark:fill-[#E5C167]">Tel: 0701408561 / 0774105855.</text>
                        <text x="250" y="378" font-size="19" font-weight="bold" fill="#634806" class="dark:fill-[#E5C167]">Email: <tspan
                                font-weight="normal" fill="#634806" class="dark:fill-white">davis48ru@gmail.com</tspan></text>
                        <text x="250" y="410" font-size="15" fill="#634806" class="dark:fill-[#D4AF37]">Accommodation for Extreme Comfort</text>
                    </g>

                    <rect x="50" y="290" width="400" height="0.5" fill="#634806" opacity="0.3" class="dark:fill-[#E5C167] dark:opacity-20" />
                </svg>

                <div class="pointer-events-none absolute inset-0 rounded-t-lg shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:rounded-t-none lg:rounded-e-lg dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]"></div>
            </div>
        </main>
    </div>

    <div class="hidden h-14.5 lg:block"></div>
</body>

</html>
