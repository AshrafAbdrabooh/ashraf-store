@extends('layouts.app')

@section('title', $perfume['name'] . ' - AshrafStore')

@section('content')
    <div class="card">
        <div class="card-body">
            <h1 class="card-title mb-3">{{ $perfume['name'] }}</h1>
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item">رقم العطر: {{ $id }}</li>
                <li class="list-group-item">التصنيف: {{ $perfume['category'] }}</li>
                <li class="list-group-item">الحجم: {{ $perfume['size'] }}</li>
                <li class="list-group-item">السعر: {{ $perfume['price'] }}</li>
            </ul>
            <a href="{{ route('perfumes.index') }}" class="btn btn-secondary">العودة إلى العطور</a>
        </div>
    </div>
@endsection
