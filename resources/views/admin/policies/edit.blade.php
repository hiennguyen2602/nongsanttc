@extends('admin.layouts.app')
@section('title', 'Sửa chính sách')
@section('page-title', 'Sửa chính sách')
@section('breadcrumbs')
    @include('admin.partials.breadcrumb', ['items' => admin_breadcrumb([
        ['label' => 'Chính sách', 'url' => route('admin.policies.index')],
        ['label' => 'Sửa chính sách'],
    ])])
@endsection
@section('content')
    @include('admin.policies.form', ['policy' => $policy])
@endsection
