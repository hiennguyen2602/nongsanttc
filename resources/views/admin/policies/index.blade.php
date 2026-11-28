@extends('admin.layouts.app')
@section('title', 'Chính sách')
@section('page-title', 'Chính sách')
@section('breadcrumbs')
    @include('admin.partials.breadcrumb', ['items' => admin_breadcrumb([
        ['label' => 'Chính sách'],
    ])])
@endsection
@section('content')
    <div class="x_panel">
        <div class="x_title">
            <h2>Chính sách</h2>
            <a href="{{ route('admin.policies.create') }}" class="btn btn-primary btn-sm">+ Thêm chính sách</a>
        </div>
        <div class="x_content">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="cell-text-wide">Tiêu đề</th>
                            <th class="cell-date">Cập nhật</th>
                            <th class="table-actions"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($policies as $policy)
                            <tr>
                                <td class="cell-text-wide font-medium">
                                    <a href="{{ route('policies.show', $policy->slug) }}" target="_blank" rel="noopener" class="admin-link hover:underline">{{ $policy->title }}</a>
                                </td>
                                <td class="cell-date">{{ $policy->updated_at->format('d/m/Y') }}</td>
                                <td class="table-actions">
                                    <a href="{{ route('admin.policies.edit', $policy) }}" class="btn btn-link btn-sm">Sửa</a>
                                    <form method="POST" action="{{ route('admin.policies.destroy', $policy) }}" class="inline" data-confirm-entity="chính sách" data-confirm-name="{{ $policy->title }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-link btn-link-danger btn-sm" data-confirm-trigger>Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-500">Chưa có chính sách nào.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $policies->links() }}</div>
        </div>
    </div>
@endsection
