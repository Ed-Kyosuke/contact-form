@extends('layouts.app')

@section('title')
    お問い合わせ内容確認 | Contact Form
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
@endsection

@section('content')
    <div class="confirm__content">
        <div class="confirm__heading">
            <h1>お問い合わせ内容確認</h1>
        </div>

        <form class="form" action="/contacts" method="post">
            @csrf
            <div class="confirm-table">
                <table class="confirm-table__inner">
                    <tbody>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header" scope="row" id="name-label">
                                お名前
                            </th>
                            <td class="confirm-table__text">
                                <input type="text" name="name" aria-labelledby="name-label"
                                    value="{{ $contact['name'] }}" readonly>
                            </td>
                        </tr>

                        <tr class="confirm-table__row">
                            <th class="confirm-table__header" scope="row" id="email-label">
                                メールアドレス
                            </th>
                            <td class="confirm-table__text">
                                <input type="text" name="email" aria-labelledby="email-label"
                                    value="{{ $contact['email'] }}" readonly>
                            </td>
                        </tr>

                        <tr class="confirm-table__row">
                            <th class="confirm-table__header" scope="row" id="tell-label">
                                電話番号
                            </th>
                            <td class="confirm-table__text">
                                <input type="text" name="tell" aria-labelledby="tell-label"
                                    value="{{ $contact['tell'] }}" readonly>
                            </td>
                        </tr>

                        <tr class="confirm-table__row">
                            <th class="confirm-table__header" scope="row" id="content-label">
                                お問い合わせ内容
                            </th>
                            <td class="confirm-table__text">
                                <textarea name="content" aria-labelledby="content-label" rows="4" readonly>{{ $contact['content'] }}</textarea>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="form__button">
                <button class="form__button-submit" type="submit">送信</button>
                <a class="form__button-back" href="/">修正する</a>
            </div>
        </form>
    </div>
@endsection