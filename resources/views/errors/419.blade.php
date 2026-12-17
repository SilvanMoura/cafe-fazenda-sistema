@extends('errors.layout')
@section('codigo', '419')
@section('titulo', 'Sessão expirada')
@section('texto', 'Por segurança, a página ficou muito tempo aberta e a sessão expirou. Recarregue a página e tente de novo.')
@section('acoes')<a class="erro-btn erro-btn-secundario" href="javascript:history.back()">Voltar</a> <a class="erro-btn erro-btn-principal" href="{{ url('/login') }}">Entrar de novo</a>@endsection
