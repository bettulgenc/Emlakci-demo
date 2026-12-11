<ol class="timeline">
    @foreach ($maddeler as $madde)
        <li class="timeline__item">
            <span class="timeline__period">{{ $madde['donem'] }}</span>
            <h4 class="timeline__role">{{ $madde['baslik'] }}</h4>
            <p class="timeline__org">{{ $madde['kurum'] }}</p>
            @if (! empty($madde['aciklama']))
                <p class="timeline__text">{{ $madde['aciklama'] }}</p>
            @endif
        </li>
    @endforeach
</ol>