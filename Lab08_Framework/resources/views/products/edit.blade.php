@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-3">Chỉnh sửa sản phẩm</h2>
    <form method="POST" action="{{ route('products.update', $product) }}">
        @method('PUT')
        @include('products.form')
        <button class="btn btn-primary">Lưu</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Hủy</a>
    </form>
</div>
@endsection
