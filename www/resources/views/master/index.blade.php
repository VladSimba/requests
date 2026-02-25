@extends('layouts.app')
@section('content')
    <h1>Заявки мастера</h1>
    <table border="1">
        <tr><th>ID</th><th>Клиент</th><th>Проблема</th><th>Статус</th><th>Действия</th></tr>
        @foreach($requests as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->client_name }}</td>
                <td>{{ $r->problem_text }}</td>
                <td>{{ $r->status }}</td>
                <td>
                    <form method="POST" action="{{ url('/master/take/'.$r->id) }}">
                        @csrf
                        <input type="hidden" name="master_id" value="2">
                        <button type="submit">Взять в работу</button>
                    </form>
                    <form method="POST" action="{{ url('/master/finish/'.$r->id) }}">
                        @csrf
                        <button type="submit">Завершить</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection
