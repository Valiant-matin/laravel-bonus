@extends('telegram-app.layout')
@section('title', 'Успех!')
@section('content')

<div class="container--total">
    <img src="{{ asset('images/icons/stars.png') }}" alt="success">
    <div class="success-title">Все готово!</div>
    <div class="success-content">Далее HR свяжется c тобой в телеграм, чтобы обсудить делали доставки.</div>
</div>

@endsection