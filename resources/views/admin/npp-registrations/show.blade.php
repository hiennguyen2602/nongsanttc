@extends('admin.layouts.app')

@section('title', 'Chi tiết đăng ký Nhà phân phối')
@section('page-title', 'Đăng ký Nhà phân phối')
@section('breadcrumbs')
    @include('admin.partials.breadcrumb', ['items' => admin_breadcrumb([
        ['label' => 'Đăng ký Nhà phân phối', 'url' => route('admin.npp-registrations.index')],
        ['label' => 'Chi tiết đăng ký'],
    ])])
@endsection

@section('content')
    <div class="x_panel">
        <div class="x_title">
            <div class="flex flex-wrap items-center gap-2">
                <h2>Thông tin đăng ký</h2>
                @if ($nppRegistration->isNew())
                    <span class="badge badge-warning">Chưa xem</span>
                @endif
            </div>
            <div class="form-actions" style="margin:0">
                <a href="{{ route('admin.npp-registrations.index') }}" class="btn btn-secondary btn-sm">Quay lại</a>
                <form method="POST" action="{{ route('admin.npp-registrations.destroy', $nppRegistration) }}" class="inline" data-confirm-entity="đăng ký của" data-confirm-name="{{ $nppRegistration->name }}">
                    @csrf @method('DELETE')
                    <button type="button" class="btn btn-danger btn-sm" data-confirm-trigger>Xóa</button>
                </form>
            </div>
        </div>

        <div class="x_content">
            <dl class="product-detail-list">
                <div>
                    <dt>Họ và tên</dt>
                    <dd>{{ $nppRegistration->name }}</dd>
                </div>
                <div>
                    <dt>Số điện thoại / Zalo</dt>
                    <dd><a href="tel:{{ preg_replace('/\s+/', '', $nppRegistration->phone) }}" class="admin-link hover:underline">{{ $nppRegistration->phone }}</a></dd>
                </div>
                <div>
                    <dt>Công ty / cửa hàng</dt>
                    <dd>{{ $nppRegistration->company ?: '—' }}</dd>
                </div>
                <div>
                    <dt>Khu vực phân phối</dt>
                    <dd>{{ $nppRegistration->province }}</dd>
                </div>
                <div>
                    <dt>Kênh bán chính</dt>
                    <dd>{{ $nppRegistration->sales_channel }}</dd>
                </div>
                <div>
                    <dt>Nhu cầu</dt>
                    <dd>{{ $nppRegistration->need }}</dd>
                </div>
                <div>
                    <dt>Ghi chú</dt>
                    <dd class="whitespace-pre-wrap">{{ $nppRegistration->notes ?: '—' }}</dd>
                </div>
                <div>
                    <dt>Thời gian gửi</dt>
                    <dd>{{ $nppRegistration->created_at->format('d/m/Y H:i') }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
