{{-- Decorative falling snow for a card. Usage: @include('admin.partials.card-snow', ['count' => 18]) --}}
<div class="card-snow" aria-hidden="true">
    @for ($i = 0; $i < ($count ?? 18); $i++)
        <span style="left: {{ mt_rand(0, 1000) / 10 }}%;
                     font-size: {{ mt_rand(7, 14) }}px;
                     animation-duration: {{ mt_rand(60, 140) / 10 }}s;
                     animation-delay: -{{ mt_rand(0, 140) / 10 }}s;
                     --drift: {{ mt_rand(-20, 20) }}px;">{{ $i % 3 === 0 ? '❄' : ($i % 3 === 1 ? '•' : '❅') }}</span>
    @endfor
</div>
