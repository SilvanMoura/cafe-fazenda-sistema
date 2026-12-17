@extends('errors.layout')
@section('codigo', '503')
@section('titulo', 'Sistema em manutenção')
@section('texto', 'O sistema está passando por manutenção rápida. Tente de novo em alguns minutos.')
@section('acoes')<a class="erro-btn erro-btn-principal" href="javascript:location.reload()">Tentar de novo</a>@endsection
