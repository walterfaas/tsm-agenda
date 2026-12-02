<div class="mb-3">
    <label for="date" class="form-label">Datum</label>
    <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror"
           value="{{ old('date', $day?->date?->format('Y-m-d') ?? '') }}" required>
    @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="label" class="form-label">Label</label>
    <input type="text" name="label" id="label" class="form-control @error('label') is-invalid @enderror"
           value="{{ old('label', $day?->label ?? '') }}" required placeholder="Bijv. Dag 1 — Kick-off">
    @error('label')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="sort_order" class="form-label">Volgorde</label>
    <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $day?->sort_order ?? 0) }}" min="0">
    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>