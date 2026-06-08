@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<h1 class="page-title mb-3">Edit User</h1>

<div class="card table-card">
    <div class="card-body">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @method('PUT')
            @include('users._form')
        </form>
    </div>
</div>
@endsection
