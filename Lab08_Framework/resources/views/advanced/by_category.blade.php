@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-3">Số sản phẩm theo danh mục</h2>
    <table class="table">
        <thead><tr><th>Danh mục</th><th>Số sản phẩm</th></tr></thead>
        <tbody>
            @foreach($categories as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->products_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
