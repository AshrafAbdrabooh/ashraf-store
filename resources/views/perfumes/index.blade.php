@extends('layouts.app')

@section('title', 'العطور - AshrafStore')

@section('content')
    <h1 class="mb-4">قائمة العطور</h1>

    @if (count($perfumes) > 0)
        <div class="row g-3">
            @foreach ($perfumes as $id => $perfume)
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $perfume['name'] }}</h5>
                            <p class="card-text mb-1">التصنيف: {{ $perfume['category'] }}</p>
                            <p class="card-text mb-1">الحجم: {{ $perfume['size'] }}</p>
                            <p class="card-text fw-bold">السعر: {{ $perfume['price'] }}</p>
                            <a href="{{ route('perfumes.show', $id) }}" class="btn btn-dark btn-sm">عرض التفاصيل</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">لا توجد عطور متاحة حالياً.</div>
    @endif
@endsection