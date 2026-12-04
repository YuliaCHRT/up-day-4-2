@extends('welcome')
@section('title', 'Личный кабинет')

@section('content')
    <h1 class="mb-3">Личный кабинет</h1>
    <p>Добро пожаловать, <strong>{{ auth()->user()->full_name }}</strong>!</p>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h2 class="h4 mb-0">Мои заявки на бронирование</h2>
        </div>
        <div class="card-body">
            <a href="{{ route('booking.create') }}" class="btn btn-primary mb-3">Создать новую заявку</a>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                    <tr>
                        <th>Помещение</th>
                        <th>Начало конференции</th>
                        <th>Оплата</th>
                        <th>Статус</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($bookings as $b)
                        <tr>
                            <td>{{ $b->room->name }}</td>
                            <td>{{ date('d.m.Y H:i', strtotime($b->start_time)) }}</td>
                            <td>{{ $b->payment_method }}</td>
                            <td>{{ $b->getStatusLabel() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Заявок пока нет</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h4 mb-0">Отзывы</h2>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('review.store') }}" class="mb-4">
                @csrf
                <div class="mb-3">
                    <label for="content" class="form-label">Оставить отзыв об услуге</label>
                    <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Отправить</button>
            </form>

            @if($reviews->count())
                <hr>
                @foreach($reviews as $r)
                    <div class="mb-3 pb-3 border-bottom">
                        <p class="mb-1">{{ $r->content }}</p>
                        <small class="text-muted">{{ date('d.m.Y H:i', strtotime($r->created_at)) }}</small>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
