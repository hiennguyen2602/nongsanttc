@php
    $initialStats = old($item->key, json_decode($item->value, true, 512, JSON_THROW_ON_ERROR));
@endphp
<div
    x-data="settingsStats"
    data-name="{{ $item->key }}"
    data-initial="{{ json_encode($initialStats, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
>
    <label class="form-label">{{ $item->label ?? $item->key }}</label>
    <template x-for="(row, index) in rows" :key="index">
        <div class="mb-3 rounded border border-slate-200 p-3">
            <div class="grid grid-cols-1 items-end gap-3 md:grid-cols-4">
                <div>
                    <label class="form-label">Số liệu</label>
                    <input type="number" min="0" max="999999999" step="1" required class="form-control" x-model="row.value" :name="fieldName(index, 'value')">
                </div>
                <div>
                    <label class="form-label">Ký hiệu / đơn vị</label>
                    <input type="text" maxlength="30" class="form-control" x-model="row.suffix" :name="fieldName(index, 'suffix')" placeholder="+, %, năm...">
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">Nhãn</label>
                    <input type="text" maxlength="255" required class="form-control" x-model="row.label" :name="fieldName(index, 'label')">
                </div>
                <div class="md:col-span-4">
                    <button type="button" class="btn btn-secondary btn-sm" @click="remove(index)" :disabled="rows.length <= 1">Xóa ô số liệu</button>
                </div>
            </div>
        </div>
    </template>
    <button type="button" class="btn btn-secondary btn-sm" @click="add()">+ Thêm ô số liệu</button>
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
