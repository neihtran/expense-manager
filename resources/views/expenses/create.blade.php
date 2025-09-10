@extends('layouts.app')

@section('content')
<h2>Thêm khoản chi</h2>

<form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Số tiền</label>
    <input name="amount" type="number" step="0.01" value="{{ old('amount') }}">
    <label>Ngày</label>
    <input name="expense_date" type="date" value="{{ old('expense_date', date('Y-m-d')) }}">
    <label>Danh mục</label>
    <select name="category_id">
        <option value="">--Chọn--</option>
        @foreach($categories as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
    </select>
    <label>Ghi chú</label>
    <textarea name="note">{{ old('note') }}</textarea>
    <label>Ảnh hóa đơn</label>
    <input type="file" name="image">
    <button type="submit">Lưu</button>
</form>
@endsection
