@extends('layout')

@section('content')
<div style="max-width: 400px; margin: 60px auto; padding: 20px; background: #1a1a1a; border-radius: 12px;">
    <h1 style="margin-bottom: 20px;">Вход в админку</h1>
    @if($errors->any())
        <p style="color: #ff6b6b;">{{ $errors->first() }}</p>
    @endif
    <form method="POST" action="{{ route('admin.login.submit') }}" style="display: flex; flex-direction: column; gap: 12px;">
        @csrf
        <input type="password" name="password" placeholder="Пароль" required style="padding: 10px; border-radius: 8px; border: 1px solid #333; background: #111; color: #fff;">
        <button type="submit" class="btn btn-primary">Войти</button>
    </form>
</div>
@endsection