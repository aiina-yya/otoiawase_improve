@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/thanks.css')}}">
@endsection

@section
<div class="thanks__page">
    <div class="thanks-page__inner">
        <p class="thanks-page__messsage">お問い合わせありがとうございました</p>
        <form class="thanks-page__form" action="/" method="get">
            <button class="thanks-page__btn btn">HOME</button>
        </form>
    </div>
</div>
<div class="thanks-page-bd__inner">
    <span class="thanks-page-bg__text">Thank you</span>
</div>
@endsection