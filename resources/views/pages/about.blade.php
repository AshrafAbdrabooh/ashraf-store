@extends('layouts.app')

@section('title', 'من نحن - AshrafStore')

@section('content')
    <h1 class="mb-3">من نحن</h1>
    <p>{{ $storeName }} متجر متخصص في تقديم عطور مختارة بعناية بجودة وثبات مناسبين.</p>
    <p>سنة التأسيس: {{ $foundedYear }}</p>
@endsection