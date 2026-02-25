@extends('layouts.app')
@section('content')
    <h1>Панель диспетчера</h1>
    <table border="1">
        <tr><th>ID</th><th>Клиент</th><th>Проблема</th><th>Статус</th><th>Мастер</th><th>Действия</th></tr>
        @foreach($requests as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->client_name }}</td>
                <td>{{ $r->problem_text }}</td>
                <td>{{ $r->status }}</td>
                <td>{{ $r->assignedTo?->name ?? '-' }}</td>
                <td>
                    @if($r->status=='new')
                        <form method="POST" action="{{ route('dispatcher.assign',$r) }}">
                            @csrf
                            <select name="master_id">@foreach($masters as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach</select>
                            <button type="submit">Назначить</button>
                        </form>
                    @endif
                    @if($r->status!='done' && $r->status!='canceled')
                        <form method="POST" action="{{ route('dispatcher.cancel',$r) }}">
                            @csrf
                            <button type="submit">Отменить</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
@endsection
