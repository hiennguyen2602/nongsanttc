@php
    $initialCoreValues = old($item->key, json_decode($item->value, true, 512, JSON_THROW_ON_ERROR));
@endphp
<div
    x-data="settingsCoreValues"
    data-name="{{ $item->key }}"
    data-initial="{{ json_encode($initialCoreValues, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
>
    <label class="form-label">{{ $item->label ?? $item->key }}</label>
    <template x-for="(row, index) in rows" :key="index">
        <div class="mb-3 rounded border border-slate-200 p-3">
            <div class="grid grid-cols-1 items-end gap-3 md:grid-cols-2">
                <div>
                    <label class="form-label">Tiêu đề</label>
                    <input type="text" maxlength="255" required class="form-control" x-model="row.title" :name="fieldName(index, 'title')">
                </div>
                <div>
                    <label class="form-label">Icon</label>
                    <div class="flex flex-wrap gap-2" role="radiogroup" aria-label="Chọn icon">
                        @foreach ([
                            'shield' => 'Huy hiệu',
                            'heart' => 'Trái tim',
                            'globe' => 'Địa cầu',
                            'leaf' => 'Lá',
                            'star' => 'Ngôi sao',
                            'check' => 'Xác nhận',
                            'users' => 'Cộng đồng',
                            'sprout' => 'Mầm cây',
                            'sun' => 'Mặt trời',
                        ] as $icon => $iconLabel)
                            <label class="cursor-pointer">
                                <input
                                    type="radio"
                                    class="peer sr-only"
                                    :name="fieldName(index, 'icon')"
                                    value="{{ $icon }}"
                                    x-model="row.icon"
                                    required
                                    aria-label="{{ $iconLabel }}"
                                >
                                <span
                                    class="flex h-11 w-11 items-center justify-center rounded-lg border transition peer-focus-visible:ring-2 peer-focus-visible:ring-brand peer-focus-visible:ring-offset-2"
                                    :class="row.icon === '{{ $icon }}' ? 'border-brand bg-brand/10 text-brand' : 'border-slate-200 bg-white text-slate-500 hover:border-brand/50 hover:text-brand'"
                                >
                                    @include('store.partials.core-value-icon', ['icon' => $icon])
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">Mô tả</label>
                    <textarea rows="3" maxlength="5000" class="form-control" x-model="row.description" :name="fieldName(index, 'description')"></textarea>
                </div>
                <div class="md:col-span-2">
                    <button type="button" class="btn btn-secondary btn-sm" @click="remove(index)" :disabled="rows.length <= 1">Xóa giá trị</button>
                </div>
            </div>
        </div>
    </template>
    <button type="button" class="btn btn-secondary btn-sm" @click="add()">+ Thêm giá trị cốt lõi</button>
    @error($item->key)
        <p class="field-error">{{ $message }}</p>
    @enderror
    @foreach ($errors->messages() as $errorKey => $messages)
        @if (str_starts_with($errorKey, $item->key . '.'))
            @foreach ($messages as $message)
                <p class="field-error">{{ $message }}</p>
            @endforeach
        @endif
    @endforeach
</div>
