@csrf
@isset($product) @method('PUT') @endisset

<div class="product-form__grid">
    <label class="product-field">Tên sản phẩm
        <input name="name" value="{{ old('name', $product->name ?? '') }}" maxlength="150" required>
        @error('name')<span class="product-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="product-field">Danh mục
        <select name="category_id" required>
            <option value="">-- Chọn danh mục --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id ?? 0) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id')<span class="product-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="product-field">Lô sản xuất
        <select name="production_lot_id" required>
            <option value="">-- Chọn lô có nhật ký --</option>
            @foreach ($lots as $lot)
                <option value="{{ $lot->id }}" @selected((int) old('production_lot_id', $product->production_lot_id ?? 0) === $lot->id)>{{ $lot->code }} – {{ $lot->name }}</option>
            @endforeach
        </select>
        @error('production_lot_id')<span class="product-field__error">{{ $message }}</span>@enderror
        @if ($lots->isEmpty())<span class="product-help">Xưởng chưa có lô sản xuất. Hãy tạo lô trước khi đăng sản phẩm.</span>@endif
    </label>
    <label class="product-field">Giá bán (VNĐ)
        <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" min="0" max="999999999999" step="1" required>
        @error('price')<span class="product-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="product-field">Đơn vị
        <input name="unit" value="{{ old('unit', $product->unit ?? 'chiếc') }}" maxlength="20" list="product-units" required>
        <datalist id="product-units"><option value="chiếc"><option value="bộ"><option value="cặp"><option value="bình"></datalist>
        @error('unit')<span class="product-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="product-field">Tồn kho
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 1) }}" min="0" required>
        @error('stock')<span class="product-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="product-field">Kích thước
        <input name="dimensions" value="{{ old('dimensions', $product->dimensions ?? '') }}" maxlength="100" placeholder="Cao 25 cm, đường kính 12 cm">
        @error('dimensions')<span class="product-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="product-field">Loại men
        <input name="glaze" value="{{ old('glaze', $product->glaze ?? '') }}" maxlength="100" placeholder="Men lam">
        @error('glaze')<span class="product-field__error">{{ $message }}</span>@enderror
    </label>
    <label class="product-field">Trạng thái
        <select name="status" required>
            <option value="published" @selected(old('status', $product->status ?? 'published') === 'published')>Công khai</option>
            <option value="hidden" @selected(old('status', $product->status ?? 'published') === 'hidden')>Ẩn</option>
        </select>
        @error('status')<span class="product-field__error">{{ $message }}</span>@enderror
    </label>
</div>

<label class="product-field">Mô tả sản phẩm
    <textarea name="description" rows="8" maxlength="10000" required>{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')<span class="product-field__error">{{ $message }}</span>@enderror
</label>
<label class="product-check"><input type="checkbox" name="is_unique" value="1" @checked(old('is_unique', $product->is_unique ?? false))> Đây là sản phẩm độc bản</label>

<div class="product-actions">
    <button class="btn" type="submit" @disabled($lots->isEmpty() || $categories->isEmpty())>Lưu sản phẩm</button>
    <a class="btn btn--outline" href="{{ route('artisan.products.index') }}">Hủy</a>
</div>
