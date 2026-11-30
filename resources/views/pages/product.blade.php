@extends('layouts.master')

@section('content')
<div>
	<h2>Daftar Product</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Product</th>
            <th>Stok</th>
            <th>Deskripsi</th>
        </tr>
        <tr>
            @foreach ($nama product as $index => $product)
            <td>{{ $index + 1 }}</td>
            <td>{{ $product[0] }}</td>
            <td>{{ $product[1] }}</td>
            <td>{{ $product[2] }}</td>
            @endsection
        </tr>
    </table>
</div>

@endsection
