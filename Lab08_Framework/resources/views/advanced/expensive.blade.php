@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-3">Sản phẩm có giá > 100000</h2>
    <ul class="list-group">
        @foreach($products as $p)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                {{ $p->name }}
                <span>{{ number_format($p->price) }} đ</span>
            </li>
        @endforeach
    </ul>
</div>
@endsection
