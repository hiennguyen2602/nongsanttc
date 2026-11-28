@extends('admin.layouts.app')
@section('title', 'Thêm chính sách')
@section('page-title', 'Thêm chính sách')
@section('breadcrumbs')
    @include('admin.partials.breadcrumb', ['items' => admin_breadcrumb([
        ['label' => 'Chính sách', 'url' => route('admin.policies.index')],
        ['label' => 'Thêm chính sách'],
    ])])
@endsection
@section('content')
    @include('admin.policies.form')
@endsection
