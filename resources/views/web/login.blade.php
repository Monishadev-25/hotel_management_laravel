@extends('layouts.web.app')

@section('content')
<div class="container mt-5">
    <h2>Login</h2>
   <form action="{{ route('login') }}" method="POST">
    @csrf
    <input type="hidden" name="redirect_to" value="http://127.0.0.1:8000/admin/book/2">

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Login</button>
</form>

</div>
@endsection
