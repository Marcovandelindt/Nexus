<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sleep Mode — PlayStation</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="ps-screensaver-page">

    <div
        class="ps-screensaver"
        data-component="ps-screensaver"
        data-games="{{ json_encode($games) }}"
    >
        {{-- Background crossfade layers --}}
        <div class="ps-screensaver__bg">
            <div class="ps-screensaver__bg-img ps-screensaver__bg-img--a"></div>
            <div class="ps-screensaver__bg-img ps-screensaver__bg-img--b"></div>
            <div class="ps-screensaver__bg-overlay"></div>
        </div>

        {{-- Close button --}}
        <button class="ps-screensaver__close" aria-label="Close screensaver">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>

        {{-- Clock --}}
        <div class="ps-screensaver__clock">
            <div class="ps-screensaver__time" aria-live="polite" aria-atomic="true"></div>
            <div class="ps-screensaver__date"></div>
        </div>

        {{-- Game info card --}}
        <div class="ps-screensaver__card">
            <div class="ps-screensaver__card-cover">
                <img class="ps-screensaver__card-img" src="" alt="">
            </div>
            <div class="ps-screensaver__card-info">
                <div class="ps-screensaver__card-platform"></div>
                <div class="ps-screensaver__card-name"></div>
                <div class="ps-screensaver__card-stats">
                    <div class="ps-screensaver__card-stat">
                        <span class="ps-screensaver__card-stat-label">Hours played</span>
                        <span class="ps-screensaver__card-stat-value ps-screensaver__hours"></span>
                    </div>
                    <div class="ps-screensaver__card-stat">
                        <span class="ps-screensaver__card-stat-label">Last played</span>
                        <span class="ps-screensaver__card-stat-value ps-screensaver__last-played"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigation arrows --}}
        <button class="ps-screensaver__nav ps-screensaver__nav--prev" aria-label="Previous game">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
            </svg>
        </button>
        <button class="ps-screensaver__nav ps-screensaver__nav--next" aria-label="Next game">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
            </svg>
        </button>

        {{-- Controls bar --}}
        <div class="ps-screensaver__controls">
            <button class="ps-screensaver__play-pause" aria-label="Pause slideshow"></button>

            <div class="ps-screensaver__speed-wrap">
                <span class="ps-screensaver__speed-label">Speed</span>
                <input
                    type="range"
                    class="ps-screensaver__speed"
                    min="2"
                    max="30"
                    value="5"
                    aria-label="Slideshow speed in seconds"
                >
                <span class="ps-screensaver__speed-value">5s</span>
            </div>

            <div class="ps-screensaver__counter" aria-live="polite" aria-atomic="true"></div>
        </div>
    </div>

</body>
</html>
