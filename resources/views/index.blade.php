@extends('telegram-app.layout')
@section('title', 'Главная')
@section('content')
<section>
    <div class="row-wbst">
        <a href="{{ URL::temporarySignedRoute('account', now()->addMinutes(30), ['user_id' => $currentUser->id]) }}" class="profile-info">
            @if (isset($currentUser->avatar))
                <img class="avatar" src="{{ asset($currentUser?->avatar) }}" alt="Avatar">
            @else
                <img src="https://img.icons8.com/?size=100&id=43985&format=png&color=000000"/>
            @endif
            <div class="profile-content">
                <span class="name">{{ $currentUser?->name }} ›</span>
                @if (isset($currentRank))
                    <span class="rank" style="color: #fff; background: linear-gradient({{$currentRank->color}}); width: max-content; padding: 0 8px;">
                        {{$currentRank->name}}
                    </span>
                @endif
            </div>
        </a>
        <div class="profile-order">
            <a href="{{ URL::temporarySignedRoute('orders', now()->addMinutes(30), ['user_id' => $currentUser->id]) }}">
                <span class="icon icon-box">
                    <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.3125 4.20604L9.4375 0.442757C9.20775 0.316307 8.94975 0.25 8.6875 0.25C8.42525 0.25 8.16725 0.316307 7.9375 0.442757L1.0625 4.20604C0.816498 4.34064 0.611252 4.53896 0.468294 4.7802C0.325337 5.02144 0.249935 5.29671 0.25 5.57713V13.0474C0.249935 13.3279 0.325337 13.6031 0.468294 13.8444C0.611252 14.0856 0.816498 14.2839 1.0625 14.4185L7.9375 18.1818C8.16721 18.3084 8.42522 18.3748 8.6875 18.3748C8.94978 18.3748 9.20779 18.3084 9.4375 18.1818L16.3125 14.4185C16.5585 14.2839 16.7637 14.0856 16.9067 13.8444C17.0497 13.6031 17.1251 13.3279 17.125 13.0474V5.57713C17.1251 5.29671 17.0497 5.02144 16.9067 4.7802C16.7637 4.53896 16.5585 4.34064 16.3125 4.20604ZM8.6875 2.16932L14.3125 5.24979L12.6383 6.16619L7.01328 3.08651L8.6875 2.16932ZM8.6875 8.32791L3.0625 5.24979L5.05937 4.15604L10.6844 7.23494L8.6875 8.32791ZM2.125 6.87401L7.75 9.95213V15.942L2.125 12.8623V6.87401ZM9.625 15.942V9.95213L11.5 8.92635V11.1873C11.5 11.4359 11.5988 11.6744 11.7746 11.8502C11.9504 12.026 12.1889 12.1248 12.4375 12.1248C12.6861 12.1248 12.9246 12.026 13.1004 11.8502C13.2762 11.6744 13.375 11.4359 13.375 11.1873V7.89979L15.25 6.87401V12.8623L9.625 15.942Z" fill="white" />
                    </svg>
                </span>
            </a>
            <!-- <span class="count"></span> -->
        </div>
    </div>
    <div class="row-wbst">
        <div class="banner">
            <div class="banner-content">
                <div class="banner-title">Твой баланс</div>
                <div class="banner-value">{{ $points }}</div>
            </div>
            <img src="{{ asset('images/icons/banner_bonus.png') }}" alt="bonus" class="banner-icon">
        </div>
    </div>
    <div class="row-wbst flex">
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

<section class="section-padding bg--white bg--radius-top">
    <div class="section-title">Каталог</div>
    <div class="sticky-filter">
        <div class="scroll-container">
            @foreach ($categories as $category)
                <a href="javascript:void(0);" class="category"
                   data-category-id="{{ $category?->id }}">{{ $category?->name }}</a>
            @endforeach
        </div>
    </div>
    <div class="element-lists" id="products-container">
        @foreach ($products as $product)
            <a class="element-list" href="{{ URL::temporarySignedRoute('products.show', now()->addMinutes(30), ['product' => $product->id, 'user_id' => $currentUser->id]) }}" data-category-id="{{ $product->categoryId }}">
                @php
                    $photoUrl = $product->photos ? $product->photos[0]['url'] : '';
                @endphp
                <img src="{{ $photoUrl }}" alt="{{ $product->name }}">
                <div class="element-title">{{ $product->name }}</div>
                <button>{{ floor($product->price) }} <img class="element-image-b" src="{{ asset('images/icons/bonus.png') }}" alt=""></button>
            </a>
        @endforeach
    </div>
</section>
@endsection
