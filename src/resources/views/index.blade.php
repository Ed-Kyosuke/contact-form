@extends('layouts.app')

@section('title')
    お問い合わせ | Contact Form
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
    <div class="contact-form__content">
        <div class="contact-form__heading">
            <h1>お問い合わせ</h1>
        </div>

        <form class="form" action="/contacts/confirm" method="post">
            @csrf
            <div class="form__group">
                <div class="form__group-title">
                    <label class="form__label--item" for="name">お名前</label>
                    <span class="form__label--required">必須</span>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="text" id="name" name="name" autocomplete="name"
                                placeholder="例：山田 太郎" aria-required="true" aria-describedby="name-error">
                    </div>
                    <div class="form__error" id="name-error">
                        @error('name')
                            {{$message}}
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form__group">
                <div class="form__group-title">
                    <label class="form__label--item" for="email">メールアドレス</label>
                    <span class="form__label--required">必須</span>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="email" id="email" name="email" autocomplete="email"
                                placeholder="例：taro@example.com" aria-required="true" aria-describedby="email-error">
                    </div>
                    <div class="form__error" id="email-error">
                        @error('email')
                            {{$message}}
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form__group">
                <div class="form__group-title">
                    <label class="form__label--item" for="tell">電話番号</label>
                    <span class="form__label--required">必須</span>
                </div>
                <div class="form__group-content">
                    <div class="form__input--text">
                        <input type="tel" id="tell" name="tell" autocomplete="tel"
                                placeholder="例：09012345678" aria-required="true" aria-describedby="tell-error">
                    </div>
                    <div class="form__error" id="tell-error">
                        @error('tell')
                            {{$message}}
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form__group">
                <div class="form__group-title">
                    <label class="form__label--item" for="content">お問い合わせ内容</label>
                </div>
                <div class="form__group-content">
                    <div class="form__input--textarea">
                        <textarea id="content" name="content" rows="6" placeholder="お問い合わせ内容をご記入ください"></textarea>
                    </div>
                </div>
            </div>

            <div class="form__button">
                <button class="form__button-submit" type="submit">確認画面へ</button>
            </div>
        </form>
    </div>
@endsection