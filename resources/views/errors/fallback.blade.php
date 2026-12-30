@extends('layouts.app')

@section('title', 'الصفحة غير موجودة - AshrafStore')

@section('content')
    <div class="p-5 bg-light rounded border text-center">
        <h1 class="display-6 mb-3">404</h1>
        <p class="mb-4">عذراً، الصفحة التي طلبتها غير موجودة ضمن AshrafStore.</p>
        <a href="{{ route('home') }}" class="btn btn-dark">العودة إلى الرئيسية</a>
    </div>
@endsection