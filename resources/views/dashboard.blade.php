@extends('layouts.app')

@section('titulo', 'Dashboard - CicloDEC')

@section('contenido')
    @include('dashboard.kpis')
    @include('dashboard.graficos')
    @include('dashboard.tablas')
@endsection