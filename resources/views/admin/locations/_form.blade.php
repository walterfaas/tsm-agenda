<div class="mb-3">
    <label for="name" class="form-label">Naam</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $location?->name ?? '') }}" required placeholder="Bijv. Zaal 1">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="sort_order" class="form-label">Volgorde</label>
    <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $location?->sort_order ?? $nextSortOrder ?? 0) }}" min="0">
    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>