@extends('layouts.auth')

@section('content')
 <form class="row g-3"  action="{{ route('registerUser') }}" method="POST">
    @csrf
     <div class="col-auto">
        <label for="staticEmail2" class="visually-hidden">Name</label>
        <input type="text" class="form-control-plaintext" name="name" value="{{ old('name') }}" placeholder="John Doe">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-auto">
        <label for="staticEmail2" class="visually-hidden">Email</label>
        <input type="text" class="form-control-plaintext" name="email" value="{{ old('email') }}" placeholder="email@example.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-auto">
        <label for="inputPassword2" class="visually-hidden">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary mb-3">Confirm identity</button>
    </div>
 </form>
 <a href="{{ route('home') }}" class="btn btn-link">Voltar para Home</a>
 <a href="{{ route('login') }}" class="btn btn-link">ja possue uma conta?</a>
@endsection
