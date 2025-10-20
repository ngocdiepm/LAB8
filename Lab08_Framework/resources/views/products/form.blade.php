@csrf

<x-input label="Tên" name="name" :value="$product->name ?? ''" />
<x-input label="Giá" name="price" type="number" :value="$product->price ?? ''" />
<x-input label="Tồn kho" name="stock" type="number" :value="$product->stock ?? 0" />

<div class="mb-3">
    <label for="category_id" class="form-label">Danh mục</label>
    <select name="category_id" id="category_id" class="form-select">
        <option value="">-- Chọn --</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    @error('category_id')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

*** End Patch