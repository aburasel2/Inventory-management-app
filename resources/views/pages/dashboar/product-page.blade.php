@extends('layouts.sidenav-layout')


@section('content')

@include('component.product.product-create')
@include('component.product.product-delete')
@include('component.product.product-update')
@include('component.product.product-list')

@endsection