@extends('telegram-app.layout')
@section('title', 'Успех!')
@section('content')

<div class="account-header">
    @if (isset($currentUser->avatar))
        <img class="avatar" src="{{ asset($currentUser?->avatar) }}" alt="Avatar">
    @endif
    <div class="account-title">{{ $currentUser->name }}</div>
    <div class="account-subtitle">
        Звание
        @if(isset($currentRank) && $currentRank)
            <span class="rank" style="color: #fff; background-color: {{ $currentRank->color }};">
                {{ $currentRank->name }}
            </span>
        @else
            <span class="rank" style="color: #fff;">Без звания</span>
        @endif
    </div>
</div>
<section class="section-padding section-margin bg--white bg--radius">
    <div class="ranking-block">
        <div class="ranking-block-top"><span>Звание</span><span>Количество баллов</span></div>
        @if(isset($rangs) && count($rangs))
            @foreach ($rangs as $rang)
            @if ($currentRank?->points > $rang->points || $currentRank?->points === $rang->points)
            <div class="ranking-item ranking-item-active">
                @else
                <div class="ranking-item ranking-item-disabled">
                    @endif

                    @if(isset($currentRank) && $currentRank->points === $rang->points)
                        <div class="checkmark current"></div>
                    @elseif (isset($currentRank) && $currentRank->points > $rang->points)
                        <div class="checkmark active"></div>
                    @else
                        <div class="checkmark"></div>
                    @endif

                    <label>
                        <span class="title">{{ $rang->name }}</span>
                        <span class="points">{{ $rang->points }}</span>
                    </label>
                </div>
            @endforeach
        @endif
    </div>
    <div class="banner">
        <div class="banner-content">
            <div class="banner-title">Твой баланс</div>
            <div class="banner-value">{{ $points }}</div>
        </div>
        <img src="{{ asset('images/icons/banner_bonus.png') }}" alt="bonus" class="banner-icon">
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
            <div class="block-content">Зарабатывай<span class="rotate pink">достижения</span><br>и баллы</div>
            <div class="banner-group">
                <img src="{{ asset('images/icons/achievements-1.png') }}" alt="achievements-1" class="banner-icon">
                <img src="{{ asset('images/icons/achievements-2.png') }}" alt="achievements-2" class="banner-icon">
                <img src="{{ asset('images/icons/achievements-3.png') }}" alt="achievements-3" class="banner-icon">
            </div>
        </a>
    </div>
</section>
<section class="section-padding section-margin bg--white bg--radius">
    <div class="detail-accordion--title">
        Топ 5 участников
    </div>
    <div class="users-list">
        @if(isset($users) && count($users))
            @foreach ($users as $user)
                <div class="user-item">
                    <img class="user-image" src="{{ $user?->avatar ? asset($user->avatar) : 'https://img.icons8.com/?size=100&id=52565&format=png&color=000000' }}" alt="{{ $user->name }}">
                    <div class="user-info">
                        <div class="name">{{ $user->name }}</div>
                        <div class="rank" style="color: #fff; background-color: {{$user->currentRank->color}};">{{$user->currentRank->name}}</div>
                    </div>
                    <div class="points">{{ $user->points }} <img class="element-image-b" src="{{ asset('images/icons/bonus_blue.png') }}" alt=""></div>
                </div>
            @endforeach
        @endif
    </div>
    <div class="detail-accordion--title detail-accordion--grey">
        Ты в рейтинге
    </div>
    <div class="users-list">
        <div class="user-item--current">
            <span class="user-position">{{ $currentUser->position }}</span>
            <img class="user-image" src="{{ $currentUser?->avatar ? asset($currentUser->avatar) : 'https://img.icons8.com/?size=100&id=52565&format=png&color=000000' }}" alt="{{ $currentUser->name }}">
            <div class="user-info">
                <div class="name">{{ $currentUser->name }}</div>
                @if(isset($currentRank) && $currentRank)
                    <div class="rank" style="color: #fff; background-color: {{$currentRank->color}};">{{$currentRank->name}}</div>
                @else
                    <div class="rank" style="color: #fff;">Без звания</div>
                @endif
            </div>
            <div class="points">{{ $points }} <img class="element-image-b" src="{{ asset('images/icons/bonus_blue.png') }}" alt=""></div>
        </div>
    </div>
</section>
@if (!empty($activities->items))
<section class="section-padding section-margin bg--white bg--radius">
    <div class="detail-accordion--title">
        Твои активности
    </div>
    <div class="activments-list">
        @foreach ($activities as $activitity)
        <div class="activments-item">
            <div class="activments-header">
                <div class="points">+{{$activitity->point}} <img class="element-image-b" src="{{ asset('storage/b.png') }}" alt=""></div>
            </div>
            <div class="activments-description">{{$activitity->name}}</div>
        </div>
        @endforeach
    </div>
</section>
@endif

<section class="section-padding section-margin bg--white bg--radius">
    <div class="detail-accordion--title">
        Твои достижения
    </div>
    <div class="achivment-list" id="achievements-container">
        <!-- подключение блока ачивок -->
    </div>
</section>

<section class="section-padding section-margin bg--white bg--radius">
    <div class="detail-accordion--title">
        Твои активности
    </div>
    <div class="activments-list" id="activities-container">
        @include('account.partials.activities-list', ['history' => $activitiesHistory])
    </div>
</section>
<section class="section-padding section-margin bg--white bg--radius">
    <div class="order-button">
        <span class="icon icon-box">
            <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16.3125 4.20604L9.4375 0.442757C9.20775 0.316307 8.94975 0.25 8.6875 0.25C8.42525 0.25 8.16725 0.316307 7.9375 0.442757L1.0625 4.20604C0.816498 4.34064 0.611252 4.53896 0.468294 4.7802C0.325337 5.02144 0.249935 5.29671 0.25 5.57713V13.0474C0.249935 13.3279 0.325337 13.6031 0.468294 13.8444C0.611252 14.0856 0.816498 14.2839 1.0625 14.4185L7.9375 18.1818C8.16721 18.3084 8.42522 18.3748 8.6875 18.3748C8.94978 18.3748 9.20779 18.3084 9.4375 18.1818L16.3125 14.4185C16.5585 14.2839 16.7637 14.0856 16.9067 13.8444C17.0497 13.6031 17.1251 13.3279 17.125 13.0474V5.57713C17.1251 5.29671 17.0497 5.02144 16.9067 4.7802C16.7637 4.53896 16.5585 4.34064 16.3125 4.20604ZM8.6875 2.16932L14.3125 5.24979L12.6383 6.16619L7.01328 3.08651L8.6875 2.16932ZM8.6875 8.32791L3.0625 5.24979L5.05937 4.15604L10.6844 7.23494L8.6875 8.32791ZM2.125 6.87401L7.75 9.95213V15.942L2.125 12.8623V6.87401ZM9.625 15.942V9.95213L11.5 8.92635V11.1873C11.5 11.4359 11.5988 11.6744 11.7746 11.8502C11.9504 12.026 12.1889 12.1248 12.4375 12.1248C12.6861 12.1248 12.9246 12.026 13.1004 11.8502C13.2762 11.6744 13.375 11.4359 13.375 11.1873V7.89979L15.25 6.87401V12.8623L9.625 15.942Z" fill="white" />
            </svg>
        </span>
        <div class="order-button--title">
            Заказы
        </div>
    </div>
    <div class="history">
        <table>
            <tr>
                <th>Товар</th>
                <th class="test-right">Списано</th>
            </tr>
            @if(isset($orders) && count($orders))
                @foreach ($orders as $order)
                    <tr>
                        <td>{{ $order->product->name ?? 'Товар не найден' }}</td>
                        <td class="test-right">-{{ $order->price }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="2" style="text-align: center; color: #666;">У вас пока нет заказов</td>
                </tr>
            @endif
        </table>
    </div>
</section>
@endsection
