@extends('layouts.app')

@section('title', 'تواصل معنا - AshrafStore')

@section('content')
    <h1 class="mb-3">تواصل معنا</h1>
    <ul class="list-group">
        <li class="list-group-item">البريد الإلكتروني: {{ $email }}</li>
        <li class="list-group-item">رقم الهاتف: {{ $phone }}</li>
    </ul>
@endsection