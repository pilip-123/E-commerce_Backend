{{--
    Christmas navbar decorations: snowy mountains, a pine forest, a decorated tree,
    jingle bells, flying cardinals, a polar bear, and Santa, Rudolph, a snowman and
    a penguin running across the navbar, with snow and colored lights.
    Shown only during the holiday season (Dec 1 – Jan 6).
    To disable, remove the @include('partials.christmas-navbar') line from layouts/admin.blade.php.
--}}
@php
    $xmNow = now();
    $xmSeason = $xmNow->month === 12 || ($xmNow->month === 1 && $xmNow->day <= 6);

    // Pine forest: [left %, height px]
    $xmForest = [
        [17, 18], [19.5, 24], [22, 16],
        [34, 22], [36.5, 15],
        [47, 26], [49.5, 18], [52, 22],
        [64, 16], [66, 23],
        [78, 20], [80.5, 26], [83, 16],
        [94, 22], [96.5, 17],
    ];

    // Village: each house gets a present from the sleigh.
    // kids: which side they stand on ('l' / 'r') and their [shirt, hat] colors.
    $xmVillage = [
        ['x' => 27,   'wall' => '#fca5a5', 'roof' => '#7f1d1d', 'side' => 'r', 'kids' => [['#3b82f6', '#ef4444'], ['#f59e0b', '#16a34a']]],
        ['x' => 41,   'wall' => '#fde68a', 'roof' => '#065f46', 'side' => 'r', 'kids' => [['#ec4899', '#facc15']]],
        ['x' => 57,   'wall' => '#a7f3d0', 'roof' => '#1e3a8a', 'side' => 'l', 'kids' => [['#ef4444', '#3b82f6'], ['#8b5cf6', '#ef4444']]],
        ['x' => 71.5, 'wall' => '#bfdbfe', 'roof' => '#78350f', 'side' => 'l', 'kids' => [['#16a34a', '#ec4899']]],
        ['x' => 88.5, 'wall' => '#ddd6fe', 'roof' => '#831843', 'side' => 'r', 'kids' => [['#f97316', '#3b82f6'], ['#06b6d4', '#ef4444']]],
    ];
    $xmGiftColors = [['#ef4444', '#fde047'], ['#22c55e', '#fff'], ['#3b82f6', '#fde047'], ['#ec4899', '#fff'], ['#a855f7', '#fde047']];

    // The sleigh crosses the navbar during the first 60% of a 24s cycle, moving from
    // left:-80px to left:calc(100% + 10px). Work out when it is over each house
    // (assuming a ~1400px-wide navbar) so the present drops at the right moment.
    $xmSleighDur = 24;
    $xmW = 1400;
    foreach ($xmVillage as &$xmHouse) {
        $xmP = 0.6 * (($xmHouse['x'] / 100) * $xmW + 80 - 16) / ($xmW + 90);
        $xmHouse['delay'] = round($xmP * $xmSleighDur, 2);
    }
    unset($xmHouse);
@endphp

@if ($xmSeason)
<style>
    .app-navbar > .container-fluid { position: relative; z-index: 2; }

    .xm-layer {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 1;
    }

    /* ---------- Mountains ---------- */
    .xm-mountains {
        position: absolute;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 44px;
    }
    .xm-mtn-back  { fill: #c7d2fe; opacity: .45; }
    .xm-mtn-front { fill: #93c5fd; opacity: .4; }
    .xm-cap       { fill: #fff; opacity: .95; }
    [data-theme="dark"] .xm-mtn-back  { fill: #1e3a5f; opacity: .7; }
    [data-theme="dark"] .xm-mtn-front { fill: #334155; opacity: .8; }
    [data-theme="dark"] .xm-cap       { fill: #cbd5e1; opacity: .35; }

    /* ---------- Pine forest ---------- */
    .xm-pine {
        position: absolute;
        bottom: 9px;
        transform: translateX(-50%);
    }
    .xm-pine-dark  { fill: #166534; }
    .xm-pine-mid   { fill: #15803d; }
    .xm-pine-light { fill: #16a34a; }
    .xm-pine-snow  { fill: #fff; }
    .xm-pine-trunk { fill: #78350f; }
    [data-theme="dark"] .xm-pine-snow { fill: #e2e8f0; }

    /* ---------- Snow ---------- */
    .xm-flake {
        position: absolute;
        top: -10px;
        color: #93c5fd;
        text-shadow: 0 0 2px rgba(59, 130, 246, .35);
        line-height: 1;
        animation: xm-fall linear infinite;
        opacity: .85;
    }
    [data-theme="dark"] .xm-flake { color: #fff; text-shadow: 0 0 4px rgba(255, 255, 255, .6); }

    @keyframes xm-fall {
        0%   { transform: translate(0, -10px) rotate(0deg); }
        50%  { transform: translate(8px, 40px) rotate(180deg); }
        100% { transform: translate(-4px, 90px) rotate(360deg); opacity: 0; }
    }

    /* ---------- Colored lights along the bottom ---------- */
    .xm-lights {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 1px;
        height: 12px;
        display: flex;
        justify-content: space-between;
        padding: 0 6px;
        border-top: 1px solid rgba(100, 116, 139, .5);
    }
    [data-theme="dark"] .xm-lights { border-top-color: rgba(148, 163, 184, .5); }

    .xm-bulb {
        position: relative;
        width: 5px;
        height: 8px;
        margin-top: 2px;
        border-radius: 50% 50% 50% 50% / 40% 40% 60% 60%;
        background: var(--xm-c);
        box-shadow: 0 2px 6px 1px var(--xm-c);
        /* faint outline so very light bulbs (white, cream) stay visible on the white navbar */
        outline: .5px solid rgba(15, 23, 42, .22);
        outline-offset: -.5px;
        animation: xm-glow 1.6s ease-in-out infinite;
    }
    [data-theme="dark"] .xm-bulb { outline-color: rgba(255, 255, 255, .15); }
    .xm-bulb::before {
        content: "";
        position: absolute;
        top: -3px;
        left: 1px;
        width: 3px;
        height: 3px;
        border-radius: 1px;
        background: #475569;
    }
    /* Bulb colors come from Settings → System Colors (--xm-c1 … --xm-c5 on .xm-lights) */
    .xm-bulb:nth-child(5n+1) { --xm-c: var(--xm-c1); animation-delay: 0s; }
    .xm-bulb:nth-child(5n+2) { --xm-c: var(--xm-c2); animation-delay: .3s; }
    .xm-bulb:nth-child(5n+3) { --xm-c: var(--xm-c3); animation-delay: .6s; }
    .xm-bulb:nth-child(5n+4) { --xm-c: var(--xm-c4); animation-delay: .9s; }
    .xm-bulb:nth-child(5n+5) { --xm-c: var(--xm-c5); animation-delay: 1.2s; }
    .xm-bulb:nth-child(even) { margin-top: 4px; }

    @keyframes xm-glow {
        0%, 100% { opacity: 1; filter: brightness(1.2); }
        50%      { opacity: .35; box-shadow: none; filter: brightness(.8); }
    }

    /* ---------- Static scene: tree + bells ---------- */
    .xm-scene {
        position: absolute;
        left: 250px;
        bottom: 12px;
        display: flex;
        align-items: flex-end;
        gap: 6px;
    }
    .xm-tree .xm-star { transform-box: fill-box; transform-origin: center; animation: xm-star 2s ease-in-out infinite; }
    .xm-tree .xm-orn { animation: xm-twinkle 1.2s ease-in-out infinite; }
    .xm-tree .xm-orn:nth-of-type(2n) { animation-delay: .4s; }
    .xm-tree .xm-orn:nth-of-type(3n) { animation-delay: .8s; }

    @keyframes xm-star {
        0%, 100% { transform: scale(1) rotate(0deg); filter: drop-shadow(0 0 1px #fde047); }
        50%      { transform: scale(1.25) rotate(20deg); filter: drop-shadow(0 0 4px #fde047); }
    }
    @keyframes xm-twinkle {
        0%, 100% { opacity: 1; }
        50%      { opacity: .3; }
    }

    .xm-bells {
        transform-origin: 50% 0;
        animation: xm-swing 1.4s ease-in-out infinite;
        margin-bottom: 14px;
    }
    @keyframes xm-swing {
        0%, 100% { transform: rotate(14deg); }
        50%      { transform: rotate(-14deg); }
    }

    /* ---------- Polar bear (sitting, waving) ---------- */
    .xm-bear {
        position: absolute;
        left: 60.5%;
        bottom: 10px;
    }
    .xm-bear-wave {
        transform-box: fill-box;
        transform-origin: 50% 100%;
        animation: xm-wave 1s ease-in-out infinite alternate;
    }
    @keyframes xm-wave {
        from { transform: rotate(-25deg); }
        to   { transform: rotate(20deg); }
    }

    /* ---------- Flying cardinals ---------- */
    .xm-flock {
        position: absolute;
        top: 24px;
        left: 100%;
        display: flex;
        gap: 4px;
        animation: xm-fly 20s linear infinite;
    }
    .xm-bird { transform: scaleX(-1); }
    .xm-bird:nth-child(2) { margin-top: 8px; }
    .xm-bird:nth-child(3) { margin-top: 2px; }
    .xm-bird-inner { animation: xm-glide 1.8s ease-in-out infinite; }
    .xm-bird:nth-child(2) .xm-bird-inner { animation-delay: -.6s; }
    .xm-bird:nth-child(3) .xm-bird-inner { animation-delay: -1.2s; }
    .xm-wing {
        transform-box: fill-box;
        transform-origin: 30% 100%;
        animation: xm-flap .25s ease-in-out infinite alternate;
    }
    @keyframes xm-fly {
        from { left: 100%; }
        to   { left: -90px; }
    }
    @keyframes xm-glide {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(5px); }
    }
    @keyframes xm-flap {
        from { transform: scaleY(1); }
        to   { transform: scaleY(-.8); }
    }

    /* ---------- Runners ---------- */
    .xm-runner {
        position: absolute;
        bottom: 12px;
        left: -40px;
        animation: xm-run 26s linear infinite;
    }
    .xm-runner-inner { display: block; }
    /*
     * Santa's trip takes 38s: run to the center (8s), stop and wave (3s),
     * run off the edge (8s), then the same back the other way.
     * Every animation below that uses 38s must keep the same keyframe percentages.
     */
    .xm-santa    { left: -230px; animation: xm-santa-run 38s linear infinite; }
    .xm-reindeer { left: -186px; animation: xm-deer-run 38s linear infinite; }

    .xm-santa-run   { animation: xm-show-run 38s linear infinite; }
    .xm-santa-stand { position: absolute; left: 0; bottom: 0; opacity: 0; animation: xm-show-stand 38s linear infinite; }
    .xm-santa-run .xm-runner-inner { animation: xm-bob .35s ease-in-out infinite alternate; }
    .xm-wave-arm {
        transform-box: fill-box;
        transform-origin: 50% 100%;
        animation: xm-wave .45s ease-in-out infinite alternate;
    }

    /* Santa + banner are centered as a group when he stops */
    @keyframes xm-santa-run {
        0%    { left: -230px;              transform: scaleX(1); }
        21%   { left: calc(50% + 74px);    transform: scaleX(1); }
        29%   { left: calc(50% + 74px);    transform: scaleX(1); }
        49%   { left: calc(100% + 200px);  transform: scaleX(1); }
        50%   { left: calc(100% + 200px);  transform: scaleX(-1); }
        71%   { left: calc(50% - 104px);   transform: scaleX(-1); }
        79%   { left: calc(50% - 104px);   transform: scaleX(-1); }
        99%   { left: -230px;              transform: scaleX(-1); }
        100%  { left: -230px;              transform: scaleX(1); }
    }
    /* Rudolph stays ~44px in front of Santa, and stops when he stops */
    @keyframes xm-deer-run {
        0%    { left: -186px;              transform: scaleX(1); }
        21%   { left: calc(50% + 118px);   transform: scaleX(1); }
        29%   { left: calc(50% + 118px);   transform: scaleX(1); }
        49%   { left: calc(100% + 244px);  transform: scaleX(1); }
        50%   { left: calc(100% + 156px);  transform: scaleX(-1); }
        71%   { left: calc(50% - 148px);   transform: scaleX(-1); }
        79%   { left: calc(50% - 148px);   transform: scaleX(-1); }
        99%   { left: -274px;              transform: scaleX(-1); }
        100%  { left: -186px;              transform: scaleX(1); }
    }
    /* Swap the running Santa for the standing, waving Santa during the stops */
    @keyframes xm-show-run {
        0%, 20.9%   { opacity: 1; }
        21%, 28.9%  { opacity: 0; }
        29%, 70.9%  { opacity: 1; }
        71%, 78.9%  { opacity: 0; }
        79%, 100%   { opacity: 1; }
    }
    @keyframes xm-show-stand {
        0%, 20.9%   { opacity: 0; }
        21%, 28.9%  { opacity: 1; }
        29%, 70.9%  { opacity: 0; }
        71%, 78.9%  { opacity: 1; }
        79%, 100%   { opacity: 0; }
    }
    /* Banner pops in, glows while Santa is stopped, then shrinks away */
    .xm-banner-pop { display: block; animation: xm-banner-pop 38s ease-in-out infinite; }
    @keyframes xm-banner-pop {
        0%, 20.6%, 29%, 70.6%, 79%, 100% { transform: scale(.3);  filter: none; }
        22.3%, 72.3%                     { transform: scale(1.3); filter: drop-shadow(0 0 6px rgba(250, 204, 21, 1)); }
        23.5%, 27.5%, 73.5%, 77.5%       { transform: scale(1.15); filter: drop-shadow(0 0 5px rgba(250, 204, 21, .9)); }
    }

    /* Banner Santa pulls behind him */
    .xm-banner {
        position: absolute;
        right: calc(100% + 8px);
        bottom: 12px;
        animation: xm-unflip 38s linear infinite;
    }
    .xm-banner-cloth {
        display: block;
        white-space: nowrap;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .03em;
        line-height: 1;
        color: #fff;
        padding: 4px 9px;
        border-radius: 3px 10px 10px 3px;
        background: linear-gradient(90deg, #b91c1c, #dc2626 45%, #16a34a);
        border: 1px solid #facc15;
        box-shadow: 0 2px 6px rgba(220, 38, 38, .35);
        text-shadow: 0 1px 1px rgba(0, 0, 0, .35);
        transform-origin: 100% 50%;
        animation: xm-flutter .5s ease-in-out infinite alternate;
    }
    .xm-banner::after {
        content: "";
        position: absolute;
        top: 50%;
        right: -9px;
        width: 10px;
        border-top: 1.5px solid #a16207;
    }
    .xm-banner-cloth .xm-banner-star { color: #fde047; }

    /* Counter-flip so the banner text stays readable when Santa turns around */
    /* ...and only show it while Santa is stopped in the center */
    @keyframes xm-unflip {
        0%, 20.6%   { transform: scaleX(1);  opacity: 0; }
        21.6%, 28%  { transform: scaleX(1);  opacity: 1; }
        29%, 49%    { transform: scaleX(1);  opacity: 0; }
        50%, 70.6%  { transform: scaleX(-1); opacity: 0; }
        71.6%, 78%  { transform: scaleX(-1); opacity: 1; }
        79%, 99%    { transform: scaleX(-1); opacity: 0; }
        100%        { transform: scaleX(1);  opacity: 0; }
    }
    @keyframes xm-flutter {
        from { transform: skewY(-3deg) translateY(0); }
        to   { transform: skewY(3deg) translateY(-1px); }
    }
    .xm-reindeer .xm-runner-inner { animation: xm-bob .3s ease-in-out infinite alternate; }
    .xm-snowman { animation-duration: 34s; animation-delay: -17s; }
    .xm-snowman .xm-runner-inner { animation: xm-hop .6s ease-in-out infinite; }
    .xm-penguin { animation-duration: 44s; animation-delay: -30s; }
    .xm-penguin .xm-runner-inner { animation: xm-waddle .4s ease-in-out infinite alternate; transform-origin: 50% 100%; }

    @keyframes xm-run {
        0%    { left: -40px;             transform: scaleX(1); }
        49%   { left: calc(100% + 10px); transform: scaleX(1); }
        50%   { left: calc(100% + 10px); transform: scaleX(-1); }
        99%   { left: -40px;             transform: scaleX(-1); }
        100%  { left: -40px;             transform: scaleX(1); }
    }
    @keyframes xm-bob {
        from { transform: translateY(0); }
        to   { transform: translateY(-2px); }
    }
    @keyframes xm-hop {
        0%, 100% { transform: translateY(0) rotate(-4deg); }
        50%      { transform: translateY(-6px) rotate(4deg); }
    }
    @keyframes xm-waddle {
        from { transform: rotate(-9deg); }
        to   { transform: rotate(9deg); }
    }

    .xm-leg, .xm-arm { transform-box: fill-box; transform-origin: 50% 0; }
    .xm-leg-f { animation: xm-step .35s ease-in-out infinite alternate; }
    .xm-leg-b { animation: xm-step .35s ease-in-out infinite alternate-reverse; }
    .xm-arm   { animation: xm-step .35s ease-in-out infinite alternate-reverse; }
    .xm-reindeer .xm-leg-f, .xm-reindeer .xm-leg-b { animation-duration: .3s; }
    @keyframes xm-step {
        from { transform: rotate(28deg); }
        to   { transform: rotate(-28deg); }
    }

    .xm-nose { animation: xm-nose 1s ease-in-out infinite; }
    @keyframes xm-nose {
        0%, 100% { filter: drop-shadow(0 0 1px #ef4444); }
        50%      { filter: drop-shadow(0 0 4px #f87171); }
    }

    /* ---------- Santa's flying sleigh ---------- */
    .xm-sleigh {
        position: absolute;
        top: 1px;
        left: -80px;
        animation: xm-sleigh-fly 24s linear infinite;
    }
    .xm-sleigh-inner {
        display: block;
        animation: xm-sleigh-bob 1.6s ease-in-out infinite alternate;
    }
    /* Golden sparkle trail */
    .xm-sleigh::before {
        content: "";
        position: absolute;
        right: calc(100% - 6px);
        top: 18px;
        width: 70px;
        height: 6px;
        background: radial-gradient(circle, #fde047 1px, transparent 1.6px) 0 0 / 7px 3px;
        -webkit-mask-image: linear-gradient(to left, #000, transparent);
                mask-image: linear-gradient(to left, #000, transparent);
        animation: xm-trail .4s linear infinite;
    }
    .xm-flydeer { animation: xm-deer-gallop .3s ease-in-out infinite alternate; }
    .xm-flydeer-2 { animation-delay: -.15s; }

    @keyframes xm-sleigh-fly {
        0%        { left: -80px; }
        60%, 100% { left: calc(100% + 10px); }
    }
    @keyframes xm-sleigh-bob {
        from { transform: translateY(-1px) rotate(-3deg); }
        to   { transform: translateY(3px) rotate(2deg); }
    }
    @keyframes xm-trail {
        from { background-position: 0 0; }
        to   { background-position: -7px 0; }
    }
    @keyframes xm-deer-gallop {
        from { transform: translateY(0); }
        to   { transform: translateY(-1.5px); }
    }

    /* ---------- Village ---------- */
    .xm-house {
        position: absolute;
        bottom: 9px;
        width: 22px;
        height: 22px;
        transform: translateX(-50%);
    }
    .xm-house > svg { display: block; }
    .xm-win { animation: xm-win 2.4s ease-in-out infinite; }
    .xm-win-2 { animation-delay: -1.1s; }
    @keyframes xm-win {
        0%, 100% { fill: #fde047; }
        50%      { fill: #fb923c; }
    }

    .xm-smoke {
        position: absolute;
        left: 14px;
        bottom: 20px;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: rgba(148, 163, 184, .6);
        animation: xm-smoke 3s ease-out infinite;
    }
    .xm-smoke-2 { animation-delay: -1.5s; }
    @keyframes xm-smoke {
        0%   { transform: translate(0, 0) scale(.6);     opacity: .8; }
        100% { transform: translate(5px, -14px) scale(1.8); opacity: 0; }
    }

    /* Present dropped from the sleigh down the chimney (24s cycle, delayed per house) */
    .xm-gift {
        position: absolute;
        left: 15px;
        bottom: 40px;
        opacity: 0;
        animation: xm-gift-drop 24s linear infinite;
    }
    @keyframes xm-gift-drop {
        0%    { opacity: 1; transform: translate(-50%, 0) rotate(0deg) scale(1); }
        3.5%  { opacity: 1; transform: translate(-50%, 19px) rotate(200deg) scale(1); }
        4.5%  { opacity: 0; transform: translate(-50%, 23px) rotate(220deg) scale(.4); }
        100%  { opacity: 0; transform: translate(-50%, 23px) scale(.4); }
    }

    /* Heart pops up when the present arrives */
    .xm-heart {
        position: absolute;
        left: 50%;
        bottom: 20px;
        font-size: 9px;
        line-height: 1;
        color: #ef4444;
        opacity: 0;
        animation: xm-heart 24s ease-out infinite;
    }
    @keyframes xm-heart {
        0%, 4.4% { opacity: 0; transform: translate(-50%, 0) scale(.5); }
        5.5%     { opacity: 1; transform: translate(-50%, -6px) scale(1.3); }
        11%      { opacity: 0; transform: translate(-50%, -18px) scale(1); }
        100%     { opacity: 0; }
    }

    /* Children waiting by their houses, jumping when the present arrives */
    .xm-kids {
        position: absolute;
        bottom: 0;
        display: flex;
        align-items: flex-end;
        gap: 2px;
    }
    .xm-kids-r { left: calc(100% + 2px); }
    .xm-kids-l { right: calc(100% + 2px); }
    .xm-kid {
        display: block;
        animation: xm-kid-jump 24s linear infinite;
    }
    .xm-kid:nth-child(2) { animation-name: xm-kid-jump-2; }
    @keyframes xm-kid-jump {
        0%, 4.5%  { transform: translateY(0); }
        5.3%      { transform: translateY(-5px); }
        6.1%      { transform: translateY(0); }
        6.9%      { transform: translateY(-5px); }
        7.7%      { transform: translateY(0); }
        8.5%      { transform: translateY(-4px); }
        9.3%, 100% { transform: translateY(0); }
    }
    @keyframes xm-kid-jump-2 {
        0%, 4.9%  { transform: translateY(0); }
        5.7%      { transform: translateY(-4px); }
        6.5%      { transform: translateY(0); }
        7.3%      { transform: translateY(-5px); }
        8.1%      { transform: translateY(0); }
        8.9%      { transform: translateY(-4px); }
        9.7%, 100% { transform: translateY(0); }
    }

    @media (max-width: 767.98px) {
        .xm-scene, .xm-bear, .xm-pine:nth-of-type(odd), .xm-kids { display: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        .xm-layer *, .xm-layer *::before { animation: none !important; }
        .xm-flake, .xm-runner, .xm-flock, .xm-sleigh, .xm-sleigh::before, .xm-gift, .xm-heart { display: none; }
    }
</style>

<div class="xm-layer" aria-hidden="true">
    {{-- Snowy mountains (two repeating ranges) --}}
    <svg class="xm-mountains">
        <defs>
            <pattern id="xm-mtn-back" width="260" height="44" patternUnits="userSpaceOnUse">
                <polygon class="xm-mtn-back" points="0,44 0,30 40,12 70,24 110,6 150,22 190,10 230,26 260,30 260,44" />
                <polygon class="xm-cap" points="32,16 40,12 48,15 44,17 40,15 36,17" />
                <polygon class="xm-cap" points="100,11 110,6 120,11 115,13 110,11 105,13" />
                <polygon class="xm-cap" points="182,14 190,10 199,14 194,16 190,14 186,16" />
            </pattern>
            <pattern id="xm-mtn-front" x="70" width="180" height="44" patternUnits="userSpaceOnUse">
                <polygon class="xm-mtn-front" points="0,44 0,36 30,22 55,32 90,16 125,30 150,24 180,36 180,44" />
                <polygon class="xm-cap" points="24,25 30,22 36,25 33,26 30,25 27,26" />
                <polygon class="xm-cap" points="82,20 90,16 98,20 94,22 90,20 86,22" />
                <polygon class="xm-cap" points="145,27 150,24 155,27 152,28 150,27 148,28" />
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#xm-mtn-back)" />
        <rect width="100%" height="100%" fill="url(#xm-mtn-front)" />
    </svg>

    {{-- Pine forest --}}
    <svg width="0" height="0" style="position:absolute">
        <symbol id="xm-pine-sym" viewBox="0 0 20 30">
            <rect class="xm-pine-trunk" x="8.5" y="25" width="3" height="5" />
            <polygon class="xm-pine-dark" points="10,12 1,26 19,26" />
            <polygon class="xm-pine-mid" points="10,6 3,18 17,18" />
            <polygon class="xm-pine-light" points="10,0 5,11 15,11" />
            <polygon class="xm-pine-snow" points="10,0 7.5,5.5 9,4.8 10,6 11,4.8 12.5,5.5" />
            <polygon class="xm-pine-snow" points="5,15 3,18 6,17 7,18 8,16.5" />
            <polygon class="xm-pine-snow" points="13,22 15,25 17,24 19,26 16,22" />
        </symbol>
    </svg>
    @foreach ($xmForest as [$xmLeft, $xmH])
        <svg class="xm-pine" style="left: {{ $xmLeft }}%;" width="{{ round($xmH * 2 / 3) }}" height="{{ $xmH }}">
            <use href="#xm-pine-sym" />
        </svg>
    @endforeach

    {{-- Decorated tree + jingle bells --}}
    <div class="xm-scene">
        <svg class="xm-tree" width="24" height="32" viewBox="0 0 30 40">
            <rect x="12.5" y="33" width="5" height="6" rx="1" fill="#92400e" />
            <polygon points="15,9 4,22 26,22" fill="#15803d" />
            <polygon points="15,15 2,30 28,30" fill="#16a34a" />
            <polygon points="15,21 0,35 30,35" fill="#22c55e" />
            <path d="M6 24 Q15 28 24 23 M4 32 Q15 36 26 31" stroke="#fde047" stroke-width="1" fill="none" stroke-dasharray="2 2" />
            <circle class="xm-orn" cx="10" cy="20" r="1.6" fill="#ef4444" />
            <circle class="xm-orn" cx="19" cy="18" r="1.6" fill="#3b82f6" />
            <circle class="xm-orn" cx="8" cy="28" r="1.6" fill="#facc15" />
            <circle class="xm-orn" cx="21" cy="27" r="1.6" fill="#ec4899" />
            <circle class="xm-orn" cx="15" cy="24" r="1.6" fill="#f97316" />
            <circle class="xm-orn" cx="13" cy="32" r="1.6" fill="#a855f7" />
            <circle class="xm-orn" cx="24" cy="33" r="1.6" fill="#ef4444" />
            <polygon class="xm-star" points="15,1 16.8,5.5 21.5,5.6 17.8,8.4 19.1,13 15,10.3 10.9,13 12.2,8.4 8.5,5.6 13.2,5.5" fill="#facc15" />
        </svg>

        <svg class="xm-bells" width="22" height="20" viewBox="0 0 30 28">
            <path d="M15 2 L15 6" stroke="#b91c1c" stroke-width="1.5" />
            <path d="M8 9 C10 4 13 5 15 7 C17 5 20 4 22 9 C19 8 17 8 15 7 C13 8 11 8 8 9Z" fill="#dc2626" />
            <circle cx="15" cy="7" r="1.6" fill="#991b1b" />
            <g transform="rotate(-18 10 10)">
                <path d="M10 9 C5 10 5 18 3 21 L17 21 C15 18 15 10 10 9Z" fill="#f59e0b" stroke="#b45309" stroke-width=".7" />
                <circle cx="10" cy="22.5" r="1.8" fill="#b45309" />
                <path d="M6 13 Q7 11 9 11" stroke="#fde68a" stroke-width="1" fill="none" />
            </g>
            <g transform="rotate(18 20 10)">
                <path d="M20 9 C15 10 15 18 13 21 L27 21 C25 18 25 10 20 9Z" fill="#fbbf24" stroke="#b45309" stroke-width=".7" />
                <circle cx="20" cy="22.5" r="1.8" fill="#b45309" />
                <path d="M16 13 Q17 11 19 11" stroke="#fef3c7" stroke-width="1" fill="none" />
            </g>
        </svg>
    </div>

    {{-- Village: houses, chimney smoke, presents and children --}}
    @foreach ($xmVillage as $xmI => $xmHouse)
        @php [$xmGc, $xmRc] = $xmGiftColors[$xmI % count($xmGiftColors)]; @endphp
        <div class="xm-house" style="left: {{ $xmHouse['x'] }}%;">
            <span class="xm-smoke"></span>
            <span class="xm-smoke xm-smoke-2"></span>

            <svg width="22" height="22" viewBox="0 0 24 24">
                <rect x="15" y="3" width="3.5" height="7" fill="#7c2d12" />
                <rect x="14.5" y="2.5" width="4.5" height="1.6" rx=".8" fill="#fff" />
                <rect x="3" y="11" width="18" height="13" fill="{{ $xmHouse['wall'] }}" />
                <polygon points="12,2 0.5,11.5 23.5,11.5" fill="{{ $xmHouse['roof'] }}" />
                <path d="M12 2 L0.5 11.5 L3 11.5 L12 4.2 L21 11.5 L23.5 11.5Z" fill="#fff" />
                <rect class="xm-win" x="4.5" y="13.5" width="4" height="4" rx=".5" />
                <rect class="xm-win xm-win-2" x="15.5" y="13.5" width="4" height="4" rx=".5" />
                <path d="M6.5 13.5 V17.5 M4.5 15.5 H8.5 M17.5 13.5 V17.5 M15.5 15.5 H19.5" stroke="{{ $xmHouse['roof'] }}" stroke-width=".5" />
                <rect x="10" y="16" width="4" height="8" rx="1" fill="#78350f" />
                <circle cx="12" cy="18.3" r="1.2" fill="none" stroke="#16a34a" stroke-width=".8" />
                <circle cx="12" cy="17.2" r=".4" fill="#ef4444" />
            </svg>

            <svg class="xm-gift" width="8" height="8" viewBox="0 0 10 10" style="animation-delay: {{ $xmHouse['delay'] }}s;">
                <rect x="1" y="3" width="8" height="7" rx=".6" fill="{{ $xmGc }}" />
                <rect x="4.2" y="3" width="1.6" height="7" fill="{{ $xmRc }}" />
                <rect x="1" y="5.6" width="8" height="1.4" fill="{{ $xmRc }}" />
                <path d="M5 3 Q2 0 2.5 2.8Z M5 3 Q8 0 7.5 2.8Z" fill="{{ $xmRc }}" stroke="{{ $xmRc }}" stroke-width=".6" />
            </svg>
            <span class="xm-heart" style="animation-delay: {{ $xmHouse['delay'] }}s;">♥</span>

            <div class="xm-kids xm-kids-{{ $xmHouse['side'] }}">
                @foreach ($xmHouse['kids'] as $xmK => [$xmShirt, $xmHat])
                    @php $xmSkin = ['#fcd9b6', '#d4a373', '#8d5524'][($xmI + $xmK) % 3]; @endphp
                    <svg class="xm-kid" width="8" height="13" viewBox="0 0 10 16" style="animation-delay: {{ $xmHouse['delay'] }}s;">
                        <rect x="3" y="12" width="1.6" height="4" fill="#1f2937" />
                        <rect x="5.4" y="12" width="1.6" height="4" fill="#1f2937" />
                        <line x1="3" y1="8.5" x2="0.8" y2="5" stroke="{{ $xmShirt }}" stroke-width="1.4" stroke-linecap="round" />
                        <line x1="7" y1="8.5" x2="9.2" y2="5" stroke="{{ $xmShirt }}" stroke-width="1.4" stroke-linecap="round" />
                        <rect x="2.5" y="7" width="5" height="6" rx="1.5" fill="{{ $xmShirt }}" />
                        <circle cx="5" cy="5" r="2.6" fill="{{ $xmSkin }}" />
                        <circle cx="4.1" cy="5" r=".35" fill="#111827" />
                        <circle cx="5.9" cy="5" r=".35" fill="#111827" />
                        <path d="M4.1 6.1 Q5 6.9 5.9 6.1" stroke="#111827" stroke-width=".35" fill="none" />
                        <path d="M2.3 4.4 Q5 -0.4 7.7 4.4Z" fill="{{ $xmHat }}" />
                        <circle cx="5" cy="1" r=".9" fill="#fff" />
                    </svg>
                @endforeach
            </div>
        </div>
    @endforeach

    {{-- Polar bear in a Santa hat, waving --}}
    <svg class="xm-bear" width="26" height="28" viewBox="0 0 34 36">
        <ellipse cx="17" cy="26" rx="11" ry="9" fill="#fff" stroke="#cbd5e1" stroke-width="1" />
        <ellipse cx="11" cy="33" rx="4" ry="2.5" fill="#fff" stroke="#cbd5e1" stroke-width="1" />
        <ellipse cx="23" cy="33" rx="4" ry="2.5" fill="#fff" stroke="#cbd5e1" stroke-width="1" />
        <ellipse class="xm-bear-wave" cx="28" cy="18" rx="2.6" ry="5" fill="#fff" stroke="#cbd5e1" stroke-width="1" />
        <circle cx="9" cy="9" r="2.6" fill="#fff" stroke="#cbd5e1" stroke-width="1" />
        <circle cx="17" cy="14" r="7.5" fill="#fff" stroke="#cbd5e1" stroke-width="1" />
        <ellipse cx="17" cy="17" rx="3.5" ry="2.6" fill="#f1f5f9" />
        <ellipse cx="17" cy="16" rx="1.5" ry="1" fill="#111827" />
        <circle cx="14" cy="12.5" r=".9" fill="#111827" />
        <circle cx="20" cy="12.5" r=".9" fill="#111827" />
        <path d="M11 9 Q16 0 25 4 L27 9Z" fill="#dc2626" />
        <rect x="10" y="8" width="15" height="2.6" rx="1.3" fill="#fff" stroke="#e2e8f0" stroke-width=".5" />
        <circle cx="26.5" cy="4.5" r="2" fill="#fff" />
        <rect x="10" y="20" width="14" height="2.6" rx="1.3" fill="#16a34a" />
    </svg>

    {{-- Flock of red cardinals --}}
    <div class="xm-flock">
        @for ($i = 0; $i < 3; $i++)
            <div class="xm-bird">
                <svg class="xm-bird-inner" width="16" height="12" viewBox="0 0 22 16">
                    <path d="M2 8 L0 5 L0 11Z" fill="#991b1b" />
                    <ellipse cx="9" cy="9" rx="7" ry="4.5" fill="#dc2626" />
                    <circle cx="15" cy="6.5" r="3.6" fill="#dc2626" />
                    <polygon points="13,4 15,0 17,3.5" fill="#dc2626" />
                    <path d="M15.5 5.5 L18.5 6 L18 8.5 L15.5 8.5Z" fill="#111827" />
                    <polygon points="18.2,6.2 21.5,7.3 18.2,8.4" fill="#f97316" />
                    <circle cx="16.3" cy="6.2" r=".6" fill="#fff" />
                    <path class="xm-wing" d="M5 8 Q9 1 13 7 Q9 9 5 8Z" fill="#b91c1c" />
                </svg>
            </div>
        @endfor
    </div>

    {{-- Santa's sleigh full of presents, pulled by flying reindeer --}}
    <div class="xm-sleigh">
        <svg class="xm-sleigh-inner" width="74" height="28" viewBox="0 0 84 32">
            <defs>
                <g id="xm-flydeer-shape">
                    <path d="M4 9 L-1 12 M5 10 L0 13.5" stroke="#78350f" stroke-width="1.2" stroke-linecap="round" />
                    <path d="M12 10 L17 12.5 M11 10.5 L15.5 14" stroke="#78350f" stroke-width="1.2" stroke-linecap="round" />
                    <ellipse cx="8" cy="8" rx="6.5" ry="3.2" fill="#a16207" />
                    <circle cx="1.8" cy="6.8" r="1.2" fill="#fff" />
                    <path d="M12 7 L14 2.5 L17 3.5 L14.5 8.5Z" fill="#a16207" />
                    <ellipse cx="16.5" cy="3" rx="2.8" ry="2" fill="#a16207" />
                    <path d="M15 1.5 L14 -1.5 M14.6 0 L12.8 -0.6 M16.6 1.2 L17.4 -1.6 M17 -0.2 L18.8 -1" stroke="#78350f" stroke-width=".8" stroke-linecap="round" fill="none" />
                    <circle cx="17" cy="2.5" r=".5" fill="#111827" />
                    <rect x="12" y="6" width="4" height="1.3" rx=".6" fill="#dc2626" transform="rotate(-60 14 6.6)" />
                </g>
            </defs>

            {{-- reins --}}
            <path d="M33 12 Q46 15 50 12 M50 12 Q60 13 68 10" stroke="#78350f" stroke-width=".7" fill="none" />

            {{-- pile of presents --}}
            <rect x="1" y="9" width="8" height="8" rx=".6" fill="#22c55e" />
            <rect x="4.3" y="9" width="1.4" height="8" fill="#fde047" />
            <rect x="7" y="4" width="7" height="7" rx=".6" fill="#3b82f6" />
            <rect x="7" y="6.8" width="7" height="1.3" fill="#fff" />
            <rect x="10" y="10" width="7" height="7" rx=".6" fill="#facc15" />
            <rect x="12.8" y="10" width="1.3" height="7" fill="#ef4444" />
            <rect x="2" y="1.5" width="6" height="6" rx=".6" fill="#ec4899" transform="rotate(-12 5 4.5)" />
            <rect x="4.4" y="1.5" width="1.2" height="6" fill="#fde047" transform="rotate(-12 5 4.5)" />
            <path d="M10.5 4 Q8.5 1.5 9.5 3.8Z M10.5 4 Q12.5 1.5 11.5 3.8Z" fill="#fff" stroke="#fff" stroke-width=".6" />

            {{-- Santa --}}
            <circle cx="23" cy="13" r="5" fill="#dc2626" />
            <rect x="26" y="11" width="6" height="2.4" rx="1.2" fill="#dc2626" transform="rotate(15 26 11)" />
            <circle cx="24.5" cy="7" r="3.2" fill="#fcd9b6" />
            <path d="M21.5 7 Q22 12.5 25 12 Q28 11.5 27.7 7 Q26 9 24.5 8.4 Q23 9 21.5 7Z" fill="#fff" />
            <circle cx="26.6" cy="7.3" r=".8" fill="#f87171" />
            <circle cx="25.5" cy="6" r=".45" fill="#111827" />
            <path d="M21.5 5 L27.8 5 Q26 0 22 0.6 Q19.5 1 18.5 3 Q21 2.8 21.5 5Z" fill="#dc2626" />
            <rect x="21" y="4.3" width="7.2" height="1.6" rx=".8" fill="#fff" />
            <circle cx="18.6" cy="3" r="1.2" fill="#fff" />

            {{-- sleigh --}}
            <path d="M2 16 L31 16 Q34 16 34 11 L37 11 Q38 23 28 23 L7 23 Q2 23 2 16Z" fill="#b91c1c" stroke="#facc15" stroke-width=".8" />
            <path d="M8 19 Q12 17 16 19 Q20 21 24 19" stroke="#facc15" stroke-width=".7" fill="none" />
            <path d="M10 23 V27 M27 23 V27" stroke="#ca8a04" stroke-width="1.2" />
            <path d="M3 27 Q2 24 4.5 24.5 M4 27 L33 27 Q38 27 38.5 22" stroke="#ca8a04" stroke-width="1.5" fill="none" stroke-linecap="round" />

            {{-- reindeer --}}
            <g transform="translate(44 9)">
                <g class="xm-flydeer"><use href="#xm-flydeer-shape" /></g>
            </g>
            <g transform="translate(63 6)">
                <g class="xm-flydeer xm-flydeer-2">
                    <use href="#xm-flydeer-shape" />
                    <circle class="xm-nose" cx="19.4" cy="3.6" r="1.3" fill="#ef4444" />
                </g>
            </g>
        </svg>
    </div>

    {{-- Rudolph the reindeer, running just ahead of Santa --}}
    <div class="xm-runner xm-reindeer">
        <svg class="xm-runner-inner" width="34" height="30" viewBox="0 0 46 40">
            <g class="xm-leg xm-leg-b">
                <rect x="9" y="22" width="3" height="13" rx="1.5" fill="#78350f" />
                <rect x="9" y="33" width="3" height="3" fill="#1f2937" />
            </g>
            <g class="xm-leg xm-leg-f">
                <rect x="27" y="22" width="3" height="13" rx="1.5" fill="#78350f" />
                <rect x="27" y="33" width="3" height="3" fill="#1f2937" />
            </g>
            <ellipse cx="6" cy="17" rx="2.5" ry="2" fill="#fff" />
            <ellipse cx="19" cy="20" rx="14" ry="7" fill="#a16207" />
            <ellipse cx="19" cy="23" rx="10" ry="3" fill="#ca8a04" opacity=".6" />
            <g class="xm-leg xm-leg-f">
                <rect x="12" y="22" width="3" height="13" rx="1.5" fill="#92400e" />
                <rect x="12" y="33" width="3" height="3" fill="#1f2937" />
            </g>
            <g class="xm-leg xm-leg-b">
                <rect x="30" y="22" width="3" height="13" rx="1.5" fill="#92400e" />
                <rect x="30" y="33" width="3" height="3" fill="#1f2937" />
            </g>
            <path d="M28 18 L33 8 L38 10 L34 20Z" fill="#a16207" />
            <rect x="29" y="15" width="7" height="2.4" rx="1.2" fill="#dc2626" transform="rotate(-60 32 16)" />
            <circle cx="33" cy="17" r="1.6" fill="#facc15" />
            <ellipse cx="38" cy="8" rx="5.5" ry="4" fill="#a16207" />
            <ellipse cx="34.5" cy="4.5" rx="1.4" ry="2.4" fill="#78350f" transform="rotate(-30 34.5 4.5)" />
            <path d="M36 4 L34 0 M35 2 L32 1 M39 4 L40 0 M39.6 2 L42 0.5" stroke="#78350f" stroke-width="1.2" stroke-linecap="round" fill="none" />
            <circle cx="39" cy="7" r=".9" fill="#111827" />
            <circle class="xm-nose" cx="43.5" cy="9" r="2" fill="#ef4444" />
        </svg>
    </div>

    {{-- Santa running --}}
    <div class="xm-runner xm-santa">
        <div class="xm-banner">
            <span class="xm-banner-pop">
                <span class="xm-banner-cloth"><span class="xm-banner-star">★</span> Christmas is coming soon! <span class="xm-banner-star">★</span></span>
            </span>
        </div>

        {{-- Standing Santa, waving (shown during the stops) --}}
        <svg class="xm-santa-stand" width="30" height="33" viewBox="0 0 44 48">
            <ellipse cx="10" cy="25" rx="8" ry="9" fill="#a16207" />
            <path d="M7 16 Q10 13 13 16" stroke="#713f12" stroke-width="2" fill="none" />
            <rect x="8" y="20" width="4" height="4" fill="#ef4444" />
            <rect x="18" y="33" width="5" height="10" rx="2" fill="#b91c1c" />
            <rect x="16" y="41" width="8" height="4" rx="2" fill="#111827" />
            <rect x="25" y="33" width="5" height="10" rx="2" fill="#dc2626" />
            <rect x="25" y="41" width="8" height="4" rx="2" fill="#111827" />
            <rect x="15" y="20" width="18" height="16" rx="8" fill="#dc2626" />
            <rect x="15" y="28" width="18" height="3" fill="#111827" />
            <rect x="22" y="27.5" width="4" height="4" fill="none" stroke="#facc15" stroke-width="1.2" />
            <rect x="15" y="34" width="18" height="2.5" rx="1.2" fill="#fff" />
            <g class="xm-wave-arm">
                <rect x="30" y="12" width="4.5" height="11" rx="2.2" fill="#ef4444" />
                <circle cx="32.2" cy="11.5" r="2.4" fill="#fff" />
            </g>
            <circle cx="25" cy="14" r="6" fill="#fcd9b6" />
            <path d="M18.5 14 Q19 25 25.5 24 Q32 23 31.5 14 Q28 18 25 16.5 Q22 18 18.5 14Z" fill="#fff" />
            <circle cx="27" cy="12.5" r=".9" fill="#111827" />
            <circle cx="30" cy="14.5" r="1.3" fill="#f87171" />
            <path d="M24 19.5 Q26 21 28 19.5" stroke="#b91c1c" stroke-width=".8" fill="none" />
            <path d="M19 9 L31 9 Q28 1 20 2 Q15 2 12 6 Q17 5 19 9Z" fill="#dc2626" />
            <rect x="18" y="8" width="14" height="3" rx="1.5" fill="#fff" />
            <circle cx="12" cy="6" r="2.2" fill="#fff" />
        </svg>

        {{-- Running Santa --}}
        <div class="xm-santa-run">
        <svg class="xm-runner-inner" width="30" height="33" viewBox="0 0 44 48">
            <ellipse cx="10" cy="25" rx="8" ry="9" fill="#a16207" />
            <path d="M7 16 Q10 13 13 16" stroke="#713f12" stroke-width="2" fill="none" />
            <rect x="8" y="20" width="4" height="4" fill="#ef4444" />
            <g class="xm-leg xm-leg-b">
                <rect x="20" y="33" width="5" height="10" rx="2" fill="#b91c1c" />
                <rect x="19" y="41" width="8" height="4" rx="2" fill="#111827" />
            </g>
            <rect x="15" y="20" width="18" height="16" rx="8" fill="#dc2626" />
            <rect x="15" y="28" width="18" height="3" fill="#111827" />
            <rect x="22" y="27.5" width="4" height="4" fill="none" stroke="#facc15" stroke-width="1.2" />
            <rect x="15" y="34" width="18" height="2.5" rx="1.2" fill="#fff" />
            <g class="xm-leg xm-leg-f">
                <rect x="23" y="33" width="5" height="10" rx="2" fill="#dc2626" />
                <rect x="23" y="41" width="8" height="4" rx="2" fill="#111827" />
            </g>
            <g class="xm-arm">
                <rect x="27" y="21" width="4.5" height="10" rx="2.2" fill="#ef4444" />
                <circle cx="29.2" cy="31.5" r="2.2" fill="#fff" />
            </g>
            <circle cx="25" cy="14" r="6" fill="#fcd9b6" />
            <path d="M18.5 14 Q19 25 25.5 24 Q32 23 31.5 14 Q28 18 25 16.5 Q22 18 18.5 14Z" fill="#fff" />
            <circle cx="27" cy="12.5" r=".9" fill="#111827" />
            <circle cx="30" cy="14.5" r="1.3" fill="#f87171" />
            <path d="M19 9 L31 9 Q28 1 20 2 Q15 2 12 6 Q17 5 19 9Z" fill="#dc2626" />
            <rect x="18" y="8" width="14" height="3" rx="1.5" fill="#fff" />
            <circle cx="12" cy="6" r="2.2" fill="#fff" />
        </svg>
        </div>
    </div>

    {{-- Snowman hopping --}}
    <div class="xm-runner xm-snowman">
        <svg class="xm-runner-inner" width="24" height="32" viewBox="0 0 30 40">
            <line x1="8" y1="24" x2="1" y2="17" stroke="#78350f" stroke-width="1.4" stroke-linecap="round" />
            <line x1="22" y1="24" x2="29" y2="17" stroke="#78350f" stroke-width="1.4" stroke-linecap="round" />
            <circle cx="15" cy="30" r="9" fill="#fff" stroke="#cbd5e1" stroke-width="1" />
            <circle cx="15" cy="17" r="6.5" fill="#fff" stroke="#cbd5e1" stroke-width="1" />
            <circle cx="15" cy="27" r="1.1" fill="#1f2937" />
            <circle cx="15" cy="31" r="1.1" fill="#1f2937" />
            <circle cx="15" cy="35" r="1.1" fill="#1f2937" />
            <rect x="9" y="21.5" width="12" height="3" rx="1.5" fill="#ef4444" />
            <rect x="17" y="22" width="3" height="7" rx="1" fill="#dc2626" />
            <circle cx="13" cy="15.5" r=".9" fill="#1f2937" />
            <circle cx="17" cy="15.5" r=".9" fill="#1f2937" />
            <path d="M15 17 L21 18 L15 19Z" fill="#f97316" />
            <path d="M12.5 19.5 Q15 21 17.5 19.5" stroke="#1f2937" stroke-width=".7" fill="none" />
            <rect x="8" y="10" width="14" height="2" rx="1" fill="#111827" />
            <rect x="10" y="3" width="10" height="7.5" rx="1" fill="#111827" />
            <rect x="10" y="8" width="10" height="1.5" fill="#16a34a" />
        </svg>
    </div>

    {{-- Penguin waddling in a scarf --}}
    <div class="xm-runner xm-penguin">
        <svg class="xm-runner-inner" width="18" height="24" viewBox="0 0 24 32">
            <ellipse cx="8" cy="30" rx="3.5" ry="1.6" fill="#f97316" />
            <ellipse cx="16" cy="30" rx="3.5" ry="1.6" fill="#f97316" />
            <ellipse cx="12" cy="18" rx="9" ry="11.5" fill="#1f2937" />
            <ellipse cx="13" cy="20" rx="6" ry="8.5" fill="#fff" />
            <ellipse cx="4" cy="19" rx="2" ry="6" fill="#111827" transform="rotate(12 4 19)" />
            <circle cx="12" cy="9" r="7" fill="#1f2937" />
            <ellipse cx="14" cy="10" rx="4.2" ry="4.5" fill="#fff" />
            <circle cx="15" cy="9" r="1" fill="#111827" />
            <polygon points="17.5,10.5 22,11.5 17.5,12.8" fill="#f59e0b" />
            <rect x="5" y="14" width="14" height="3" rx="1.5" fill="#dc2626" />
            <rect x="6" y="15" width="3" height="7" rx="1" fill="#b91c1c" />
            <path d="M6 5 Q12 -4 19 4Z" fill="#16a34a" />
            <circle cx="12" cy="0.8" r="1.6" fill="#fff" />
        </svg>
    </div>

    {{-- Colored lights --}}
    <div class="xm-lights" id="xmLights"
        style="@foreach (\App\Support\ThemeSettings::lightColors() as $xmLi => $xmLc)--xm-c{{ $xmLi + 1 }}: {{ $xmLc }}; @endforeach">
        @for ($i = 0; $i < 60; $i++)
            <span class="xm-bulb"></span>
        @endfor
    </div>

    {{-- Snow (on top of everything) --}}
    @for ($i = 0; $i < 28; $i++)
        <span class="xm-flake"
            style="left: {{ mt_rand(0, 1000) / 10 }}%;
                   font-size: {{ mt_rand(6, 12) }}px;
                   animation-duration: {{ mt_rand(50, 110) / 10 }}s;
                   animation-delay: -{{ mt_rand(0, 100) / 10 }}s;">{{ $i % 3 === 0 ? '❄' : '•' }}</span>
    @endfor
</div>
@endif
