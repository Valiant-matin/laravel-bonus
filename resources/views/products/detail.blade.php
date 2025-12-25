@extends('telegram-app.layout')
@section('title', 'Детальная - Худи')
@section('content')

<div id="productCarousel" class="carousel slide" data-bs-ride="carousel">
    @if(count($product->photos) > 1)
    <div class="carousel-indicators">
        @foreach($product->photos as $index => $photo)
        <button type="button" data-bs-target="#productCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $index + 1 }}"></button>
        @endforeach
    </div>
    @endif
    <div class="carousel-inner">
        @foreach($product->photos as $index => $photo)
        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
            <img src="{{ $photo['url'] }}" class="d-block w-100" style="height:400px; object-fit:contain;" alt="{{ $product->name }}">
        </div>
        @endforeach
    </div>
</div>
<section class="section-padding section-margin bg--white bg--radius">
    <div class="score">{{(int)$product->price}} <img class="element-image-b" src="{{ asset('images/icons/bonus_blue.png') }}" alt=""></div>
    <div class="product-title">{{$product->name}}</div>
</section>

<section class="section-padding section-margin bg--white bg--radius">
    <div class="detail-accordion--title">
        Описание
    </div>
    <div class="detail-accordion--grey">
        {!! $product->description !!}
    </div>
</section>

<section class="section-padding section-margin bg--white bg--radius">
    <div class="detail-accordion--title">
        Условия покупки
    </div>
    <div class="detail-accordion--grey">
        @if($conditionsBlockOne && $conditionsBlockOne->description)
            {!! $conditionsBlockOne->description !!}
        @else
            После оплаты менеджер свяжется с вами через Телеграм, чтобы обсудить детали доставки. Если по заказу долго нет обратной связи от менеджера, то свой вопрос можно направить в Телеграм по адресу <span class="color">@anchhhor</span>.
        @endif
    </div>
</section>

<section class="section-padding section-margin bg--white bg--radius" style="margin-bottom: 100px;">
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

<div class="block-price">
    @if ($currentUser && $currentUser->productBuy)
        <button class="button button-disabled button-price">Не купить больше 1 раза</button>
    @elseif ($currentUser && (int)$product->price <= (int)$userPoints)
        <button class="button button-price" id="buyButton" data-product-id="{{ $product->id }}" js-button-buy="{{ $product->id }}">Купить за {{(int)$product->price}} баллов</button>
    @elseif ($currentUser)
        <button class="button button-disabled button-price">Не хватает {{(int)$product->price - (int)$userPoints}} баллов</button>
    @else
        <button class="button button-disabled button-price">Авторизуйтесь для покупки</button>
    @endif
</div>
@endsection

<!-- Модальное окно подтверждения покупки -->
<div class="modal fade" id="buyConfirmModal" tabindex="-1" aria-labelledby="buyConfirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="buyConfirmModalLabel">Подтвердите покупку</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
      </div>
      <div class="modal-body">
        Вы уверены, что хотите купить <b>{{ $product->name }}</b> за <b>{{ (int)$product->price }} баллов</b>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
        <button type="button" class="btn btn-primary" id="confirmBuyBtn">Купить</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var buyButton = document.getElementById('buyButton');
    var confirmBuyBtn = document.getElementById('confirmBuyBtn');
    var buyModal = new bootstrap.Modal(document.getElementById('buyConfirmModal'));

    if (buyButton) {
        buyButton.addEventListener('click', function(e) {
            e.preventDefault();
            buyModal.show();
        });
    }

    confirmBuyBtn.addEventListener('click', function() {
        var productId = buyButton.getAttribute('data-product-id');

        // Отправляем AJAX-запрос на покупку
        fetch('/products/buy-confirm', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId
            })
        })
        .then(response => response.json())
        .then(data => {
            buyModal.hide();

            if (data.success) {
                window.location.href = '/success';
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            buyModal.hide();
            alert('Произошла ошибка при совершении покупки');
            console.error('Error:', error);
        });
    });
});
</script>
@endpush
