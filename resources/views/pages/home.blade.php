@extends('layouts.app')

@section('title', 'الرئيسية - AshrafStore')

@section('content')
    <div class="p-4 bg-light rounded border">
        <h1 class="mb-3">أهلاً بك في {{ $storeName }}</h1>
        <p class="mb-3">اكتشف تشكيلة مختارة من العطور الشرقية والناعمة والخشبية.</p>
        <a href="{{ route('perfumes.index') }}" class="btn btn-dark">تصفح العطور</a>
    </div>
@endsection