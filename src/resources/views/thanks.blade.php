@extends('layouts.app')

@section('title')
    お問い合わせ完了 | Contact Form
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')
    <div class="thanks__content">
        <div class="thanks__heading">
            <h1>お問い合わせありがとうございました</h1>
        </div>
        <a class="thanks__link" href="/">トップページに戻る</a>
    </div>
@endsection