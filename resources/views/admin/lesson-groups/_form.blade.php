<div class="mb-3">
    <label for="name" class="form-label">Naam</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $lessonGroup?->name ?? '') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="code" class="form-label">Code</label>
    <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror"
           value="{{ old('code', $lessonGroup?->code ?? '') }}" required maxlength="20"
           placeholder="Bijv. BW-A">
    <div class="form-text">Korte code zichtbaar in de PWA.</div>
    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="sort_order" class="form-label">Volgorde</label>
    <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $lessonGroup?->sort_order ?? $nextSortOrder ?? 0) }}" min="0">
    <div class="form-text">Lager = hoger in de lijst. Je kunt ook ↑↓ gebruiken op het overzicht.</div>
    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>