<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="form-group">
        <label for="name" class="form-label">Название</label>
        <input type="text" id="name" name="name" class="form-input"
               value="{{ old('name', $service->name ?? '') }}">
        @error('name') <span class="form-error">{{ $message }}</span> @enderror
    </div>
    <div class="form-group">
        <label for="description" class="form-label">Описание</label>
        <textarea
            id="description"
            name="description"
            class="form-textarea"
            rows="4"
        >{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="price" class="form-label">Цена, ₽</label>
        <input
            type="number"
            id="price"
            name="price"
            class="form-input"
            step="0.01"
            min="0"
            value="{{ old('price', $service->price ?? '') }}"
        >
        @error('price')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn--primary">Сохранить</button>
        <a href="{{ route('services.index') }}" class="btn btn--disabled">Отмена</a>
    </div>
</form>
