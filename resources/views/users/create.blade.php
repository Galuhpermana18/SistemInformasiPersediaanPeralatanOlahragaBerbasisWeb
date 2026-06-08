@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<h1 class="page-title mb-3">Tambah User</h1>

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @include('users._form')
        </form>
    </div>
</div>
@endsection
