@extends('telegram-app.layout')
@section('title', 'Главная')
@section('content')
@if (empty($orders))
    <div class="empty-basket">
        <div class="title">Упс!</div>
        <div class="description">У тебя ещё нет покупок.</div>
    </div>
@else
    <div class="page-basket">
        <h1 class="title-h1">
            Заказы
        </h1>
        <section class="section-padding section-margin bg--white bg--radius">
            <div class="order-list">
                @foreach ($orders as $item)
                    <div class="order-item" style="display: flex; gap: 30px;">
                        @if(!empty($item->product?->photos) && is_iterable($item->product->photos))
                            @foreach($item->product->photos as $index => $photo)
                                @if(!empty($photo['url']))
                                    <img src="{{ $photo['url'] }}" alt="" style="width: 100px;height: auto;">
                                @endif
                            @endforeach
                        @endif

                        <div class="order-info">
                            <span class="order-status" style="background-color: {{$colors[$item->status]}}">{{ $statuses[$item->status] ?? $item->status }}</span>
                            <div class="order-name">{{ $item->product->name }}</div>
                            <div class="points">{{ $item->price }} <img class="element-image-b" src="{{ asset('images/icons/bonus-svg.svg') }}" alt=""></div>
                        </div>
                    </div>
                    <hr>
                @endforeach
            </div>
        </section>
        <section class="section-padding section-margin bg--white bg--radius">
            <div class="detail-accordion--title">
                Заработать баллы
            </div>
            <div class="row-wbst flex no-padding">
            <a href="{{ URL::temporarySignedRoute('activities', now()->addMinutes(30), ['user_id' => $currentUser->id]) }}" class="block block-actv block-actv--first">
                    <div class="block-title">Активности</div>
                    <div class="block-content">Получай баллы <br>за <span class="rotate purple">задания</span></div>
                    <img src="{{ asset('images/icons/activity-1.png') }}" alt="activity-1" class="banner-icon">
                </a>
                <a href="{{ URL::temporarySignedRoute('achievements', now()->addMinutes(30), ['user_id' => $currentUser->id]) }}" class="block block-actv block-actv--second">
                    <div class="block-title">Достижения</div>
                    <div class="block-content">Зарабатывай <span class="rotate pink">достижения</span><br>и баллы</div>
                    <div class="banner-group">
                        <img src="{{ asset('images/icons/achievements-1.png') }}" alt="achievements-1" class="banner-icon">
                        <img src="{{ asset('images/icons/achievements-2.png') }}" alt="achievements-2" class="banner-icon">
                        <img src="{{ asset('images/icons/achievements-3.png') }}" alt="achievements-3" class="banner-icon">
                    </div>
                </a>
            </div>
        </section>
        <div class="page-activities">
            <section class="section-padding section-margin bg--white bg--radius">
                <div class="detail-accordion--title">
                    Условия покупки
                </div>
                <div class="detail-accordion--grey">
                    @if($conditionsBlockOne && $conditionsBlockOne->description)
                        {!! $conditionsBlockOne->description !!}
                    @endif
                </div>
            </section>
        </div>
    </div>
@endif
@endsection
