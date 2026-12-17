@extends('errors.layout')
@section('codigo', '401')
@section('titulo', 'Entre no sistema')
@section('texto', 'Você precisa entrar com seu usuário e senha para ver esta página.')
@section('acoes')<a class="erro-btn erro-btn-principal" href="{{ url('/login') }}">Entrar</a>@endsection
