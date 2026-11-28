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
                    <select required class="form-control" x-model="row.icon" :name="fieldName(index, 'icon')">
                        <option value="shield">Huy hiệu — Chất lượng</option>
                        <option value="heart">Trái tim — Tận tâm</option>
                        <option value="globe">Địa cầu — Bền vững</option>
                    </select>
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
