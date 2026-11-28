@php
    $initialRows = old($item->key, json_decode($item->value, true, 512, JSON_THROW_ON_ERROR));
    $initialRows = array_map(function (array $row) {
        $row['_imageUrl'] = filled($row['image'] ?? null) ? store_media_url($row['image'], 'medium') : '';

        return $row;
    }, $initialRows);
@endphp
<div
    x-data="settingsNppRepeater(@js($item->key), @js($initialRows), @js($fields))"
    class="npp-settings-repeater"
>
    <label class="form-label">{{ $item->label ?? $item->key }}</label>
    <template x-for="(row, index) in rows" :key="index">
        <div class="mb-3 rounded border border-slate-200 p-3">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                <template x-for="field in fields" :key="field.key">
                    <div :class="field.type === 'textarea' || field.type === 'image' ? 'md:col-span-2' : ''">
                        <label class="form-label" x-text="field.label"></label>

                        <template x-if="field.type === 'image'">
                            <div>
                                <input type="hidden" :name="fieldName(index, field.key)" x-model="row[field.key]">
                                <template x-if="row._imageUrl">
                                    <div class="image-card mb-2 max-w-xs">
                                        <img :src="row._imageUrl" alt="">
                                        <div class="image-card-bar">
                                            <button type="button" class="image-card-remove" @click="clearImage(index)">Bỏ ảnh</button>
                                        </div>
                                    </div>
                                </template>
                                <input type="file" accept="image/*" class="form-control" :name="fileName(index)" @change="setImage(index, $event)">
                                <p class="mt-1 text-xs text-slate-500">{{ image_upload_hint() }}</p>
                            </div>
                        </template>

                        <template x-if="field.type === 'textarea'">
                            <textarea rows="3" class="form-control" :name="fieldName(index, field.key)" x-model="row[field.key]"></textarea>
                        </template>

                        <template x-if="field.type === 'select'">
                            <select class="form-select" :name="fieldName(index, field.key)" x-model="row[field.key]">
                                <option value="">— Chọn —</option>
                                <template x-for="option in field.options" :key="option.value">
                                    <option :value="option.value" x-text="option.label"></option>
                                </template>
                            </select>
                        </template>

                        <template x-if="field.type === 'text'">
                            <input type="text" class="form-control" :name="fieldName(index, field.key)" x-model="row[field.key]" :maxlength="field.maxlength || 255">
                        </template>
                    </div>
                </template>
            </div>
            <button type="button" class="btn btn-secondary btn-sm mt-3" @click="remove(index)">Xóa mục này</button>
        </div>
    </template>

    <button type="button" class="btn btn-secondary btn-sm" @click="add()">+ Thêm mục</button>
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
