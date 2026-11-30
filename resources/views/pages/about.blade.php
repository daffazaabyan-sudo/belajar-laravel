@extends('layouts.master')

@section('content')
<div class="alert alert-primary" role="alert">
	Selamat datang, {{$nama}} dari kelas {{$kelas}} dengan NIM {{$nim}}
</div>

@endsection
