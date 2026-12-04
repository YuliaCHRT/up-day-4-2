@extends('welcome')
@section('title', 'Оформление заявки')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h1 class="mb-3">Оформление заявки на бронирование</h1>
                    <p class="text-muted mb-4">Выберите помещение, дату начала конференции и способ оплаты.</p>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $e)
                                <div>{{ $e }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('booking.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="room_id" class="form-label">Помещение</label>
                            <select class="form-select" id="room_id" name="room_id" required>
                                <option value="" selected disabled>Выберите помещение...</option>
                                @foreach($rooms as $r)
                                    <option value="{{ $r->id }}">
                                        {{ $r->name }} ({{ $r->getTypeLabel() }}, до {{ $r->capacity }} чел.)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="start_time" class="form-label">Дата и время начала конференции</label>
                            <input type="datetime-local" class="form-control" id="start_time" name="start_time" required>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Способ оплаты</label>
                            <select class="form-select" id="payment_method" name="payment_method" required>
                                <option value="" selected disabled>Выберите способ...</option>
                                <option value="Банковская карта">Банковская карта</option>
                                <option value="Счёт от юр. лица">Счёт от юридического лица</option>
                                <option value="Наличные">Наличные</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Отправить заявку</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
