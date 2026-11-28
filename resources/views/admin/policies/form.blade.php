<div class="x_panel">
    <div class="x_title"><h2>{{ isset($policy) ? 'Sửa chính sách' : 'Thêm chính sách' }}</h2></div>
    <div class="x_content">
        <form method="POST" action="{{ isset($policy) ? route('admin.policies.update', $policy) : route('admin.policies.store') }}" class="admin-form-policy">
            @csrf
            @if (isset($policy))
                @method('PUT')
            @endif

            <div class="mb-3">
                <label for="policy-title" class="form-label">Tiêu đề *</label>
                <input id="policy-title" name="title" value="{{ old('title', $policy->title ?? '') }}" required maxlength="255" class="form-control">
                @error('title')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Nội dung *</label>
                @include('admin.partials.rich-editor', ['name' => 'content', 'value' => $policy->content ?? ''])
                @error('content')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Lưu chính sách</button>
                <a href="{{ route('admin.policies.index') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
