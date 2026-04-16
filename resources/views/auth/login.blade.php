@extends('layouts.auth')

@section('content')
 <form class="row g-3"  action="{{ route('logar') }}" method="POST">
    @csrf
    <div class="col-auto">
        <label for="staticEmail2" class="visually-hidden">Email</label>
        <input type="text" class="form-control-plaintext" name="email" value="{{ old('email') }}" placeholder="email@example.com">
    </div>
    <div class="col-auto">
        <label for="inputPassword2" class="visually-hidden">Password</label>
        <input type="password" class="form-control" name="password" placeholder="Password">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary mb-3">Confirm identity</button>
    </div>
 </form>
 <a href="{{ route('home') }}" class="btn btn-link">Voltar para Home</a>
 <a href="{{ route('createUser') }}" class="btn btn-link">se Registrar aqui</a>
@endsection