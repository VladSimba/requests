@extends('layouts.app')
@section('content')
    <h1>Создать заявку</h1>
    <form method="POST" action="{{ route('requests.store') }}">
        @csrf
        <input name="client_name" placeholder="Клиент">
        <input name="phone" placeholder="Телефон">
        <input name="address" placeholder="Адрес">
        <textarea name="problem_text" placeholder="Проблема"></textarea>
        <button type="submit">Создать</button>
    </form>
@endsection
