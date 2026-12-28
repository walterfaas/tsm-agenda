@props([
    'instructor' => null,
    'size' => 36,
    'tooltip' => true,
])

@if ($instructor && ($instructor->profile_one_path || $instructor->profile_two_path))
    <span class="instructor-avatars d-inline-flex align-items-center flex-shrink-0" role="group"
          aria-label="Docenten {{ $instructor->name }}">
        @if ($instructor->profile_one_path)
            <img src="{{ $instructor->profileOneImageUrl() }}"
                 alt=""
                 width="{{ $size }}"
                 height="{{ $size }}"
                 class="instructor-avatar rounded-circle object-fit-cover border"
                 loading="lazy"
                 decoding="async"
                 @if ($tooltip && $instructor->profile_one_name)
                     data-bs-toggle="tooltip"
                     data-bs-placement="top"
                     title="{{ $instructor->profile_one_name }}"
                 @endif>
        @endif
        @if ($instructor->profile_two_path)
            <img src="{{ $instructor->profileTwoImageUrl() }}"
                 alt=""
                 width="{{ $size }}"
                 height="{{ $size }}"
                 class="instructor-avatar rounded-circle object-fit-cover border"
                 loading="lazy"
                 decoding="async"
                 @if ($tooltip && $instructor->profile_two_name)
                     data-bs-toggle="tooltip"
                     data-bs-placement="top"
                     title="{{ $instructor->profile_two_name }}"
                 @endif>
        @endif
    </span>
@endif