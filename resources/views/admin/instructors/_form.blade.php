<div class="mb-3">
    <label for="name" class="form-label">Naam</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $instructor?->name ?? '') }}" required placeholder="Bijv. Jamie & Kim">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="sort_order" class="form-label">Volgorde</label>
    <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $instructor?->sort_order ?? $nextSortOrder ?? 0) }}" min="0">
    <div class="form-text">Volgorde in keuzelijsten bij lessen.</div>
    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>