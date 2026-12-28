@extends('adminlte::page')

@section('css')

<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

@include('admin.partials.datatables-css')

@yield('page_css')

@stop


@section('js')

@include('admin.partials.datatables-js')

@yield('page_js')

@stop