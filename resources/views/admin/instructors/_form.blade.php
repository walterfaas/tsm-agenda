@php
    $composedName = \App\Models\Instructor::composeDisplayName(
        old('profile_one_name', $instructor?->profile_one_name ?? ''),
        old('profile_two_name', $instructor?->profile_two_name ?? ''),
    );
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="profile_one_name" class="form-label">Docent 1 — naam</label>
        <input type="text" name="profile_one_name" id="profile_one_name"
               class="form-control @error('profile_one_name') is-invalid @enderror"
               value="{{ old('profile_one_name', $instructor?->profile_one_name ?? '') }}"
               placeholder="Bijv. Jamie"
               data-profile-name>
        @error('profile_one_name')<div class="invalid-feedback">{{ $message }}</div>@enderror

        <label for="profile_one_image" class="form-label mt-3">Profielfoto (optioneel)</label>
        @if ($instructor?->profile_one_path)
            <div class="d-flex align-items-center gap-3 mb-2">
                <img src="{{ $instructor->profileOneImageUrl() }}"
                     alt=""
                     width="72" height="72"
                     class="rounded object-fit-cover border"
                     @if ($instructor->profile_one_name) title="{{ $instructor->profile_one_name }}" @endif>
                <div class="form-check mb-0">
                    <input type="hidden" name="remove_profile_one" value="0">
                    <input class="form-check-input" type="checkbox" name="remove_profile_one" id="remove_profile_one" value="1"
                           @checked(old('remove_profile_one'))>
                    <label class="form-check-label" for="remove_profile_one">Foto verwijderen</label>
                </div>
            </div>
        @endif
        <input type="file" name="profile_one_image" id="profile_one_image"
               class="form-control @error('profile_one_image') is-invalid @enderror" accept="image/*">
        <div class="form-text">Wordt opgeslagen als vierkante thumbnail van 800×800 px (JPEG).</div>
        @error('profile_one_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="profile_two_name" class="form-label">Docent 2 — naam</label>
        <input type="text" name="profile_two_name" id="profile_two_name"
               class="form-control @error('profile_two_name') is-invalid @enderror"
               value="{{ old('profile_two_name', $instructor?->profile_two_name ?? '') }}"
               placeholder="Bijv. Kim"
               data-profile-name>
        @error('profile_two_name')<div class="invalid-feedback">{{ $message }}</div>@enderror

        <label for="profile_two_image" class="form-label mt-3">Profielfoto (optioneel)</label>
        @if ($instructor?->profile_two_path)
            <div class="d-flex align-items-center gap-3 mb-2">
                <img src="{{ $instructor->profileTwoImageUrl() }}"
                     alt=""
                     width="72" height="72"
                     class="rounded object-fit-cover border"
                     @if ($instructor->profile_two_name) title="{{ $instructor->profile_two_name }}" @endif>
                <div class="form-check mb-0">
                    <input type="hidden" name="remove_profile_two" value="0">
                    <input class="form-check-input" type="checkbox" name="remove_profile_two" id="remove_profile_two" value="1"
                           @checked(old('remove_profile_two'))>
                    <label class="form-check-label" for="remove_profile_two">Foto verwijderen</label>
                </div>
            </div>
        @endif
        <input type="file" name="profile_two_image" id="profile_two_image"
               class="form-control @error('profile_two_image') is-invalid @enderror" accept="image/*">
        <div class="form-text">Optioneel — bij twee namen wordt de koppelnaam met &amp; samengesteld.</div>
        @error('profile_two_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="alert alert-light border mb-3 py-2 small">
    Koppelnaam in keuzelijsten:
    <strong id="instructor-composed-name">{{ $composedName !== '' ? $composedName : '—' }}</strong>
</div>

<div class="mb-3">
    <label for="sort_order" class="form-label">Volgorde</label>
    <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
           value="{{ old('sort_order', $instructor?->sort_order ?? $nextSortOrder ?? 0) }}" min="0">
    <div class="form-text">Volgorde in keuzelijsten bij lessen.</div>
    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const nameFields = document.querySelectorAll('[data-profile-name]');
                const output = document.getElementById('instructor-composed-name');
                if (!nameFields.length || !output) {
                    return;
                }

                const refresh = () => {
                    const names = Array.from(nameFields)
                        .map((field) => field.value.trim())
                        .filter((value) => value !== '');

                    output.textContent = names.length ? names.join(' & ') : '—';
                };

                nameFields.forEach((field) => field.addEventListener('input', refresh));
            });
        </script>
    @endpush
@endonce