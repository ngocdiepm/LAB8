@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-3">Sinh viên và số môn đã đăng ký</h2>
    <table class="table">
        <thead><tr><th>Tên</th><th>Email</th><th>Số môn</th></tr></thead>
        <tbody>
            @foreach($students as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                <td>{{ $s->courses_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
