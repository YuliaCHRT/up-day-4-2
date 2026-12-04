@extends('welcome')
@section('title', 'Панель администратора')

@section('content')
    <h1 class="mb-3">Панель администратора</h1>
    <p class="text-muted">Всего заявок: {{ $bookings->count() }}</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Помещение</th>
                        <th>Начало</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td>{{ $b->id }}</td>
                            <td>
                                <strong>{{ $b->user->full_name }}</strong><br>
                                <small class="text-muted">{{ $b->user->email }}</small><br>
                                <small class="text-muted">{{ $b->user->phone }}</small>
                            </td>
                            <td>{{ $b->room->name }}</td>
                            <td>{{ date('d.m.Y H:i', strtotime($b->start_time)) }}</td>
                            <td>{{ $b->payment_method }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.update.status', $b->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="new"       {{ $b->status == 'new'       ? 'selected' : '' }}>Новая</option>
                                        <option value="assigned"  {{ $b->status == 'assigned'  ? 'selected' : '' }}>Мероприятие назначено</option>
                                        <option value="completed" {{ $b->status == 'completed' ? 'selected' : '' }}>Мероприятие завершено</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Заявок пока нет</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
