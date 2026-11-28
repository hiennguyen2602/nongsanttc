@extends('admin.layouts.app')

@section('title', 'Đăng ký Nhà phân phối')
@section('page-title', 'Đăng ký Nhà phân phối')
@section('breadcrumbs')
    @include('admin.partials.breadcrumb', ['items' => admin_breadcrumb([
        ['label' => 'Đăng ký Nhà phân phối'],
    ])])
@endsection

@section('content')
    <div class="x_panel">
        <div class="x_title"><h2>Danh sách đăng ký</h2></div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="cell-text">Người đăng ký</th>
                            <th class="cell-text">Liên hệ</th>
                            <th class="cell-text">Tỉnh/thành</th>
                            <th class="cell-text-wide">Nhu cầu</th>
                            <th class="cell-date">Thời gian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $registration)
                            <tr>
                                <td class="cell-text">
                                    <a href="{{ route('admin.npp-registrations.show', $registration) }}" class="inline-flex items-center gap-1.5 admin-link font-medium hover:underline">
                                        {{ $registration->name }}
                                        @if ($registration->isNew())
                                            <span class="shrink-0 badge badge-warning">Mới</span>
                                        @endif
                                    </a>
                                    @if ($registration->company)
                                        <div class="text-xs text-slate-500">{{ $registration->company }}</div>
                                    @endif
                                </td>
                                <td class="cell-text">{{ $registration->phone }}</td>
                                <td class="cell-text">{{ $registration->province }}</td>
                                <td class="cell-text-wide">{{ $registration->need }}</td>
                                <td class="cell-date text-sm">{{ $registration->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400">Chưa có đăng ký Nhà phân phối nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($registrations->hasPages())
                <div class="mt-4">{{ $registrations->links() }}</div>
            @endif
        </div>
    </div>
@endsection
