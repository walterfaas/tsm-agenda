@php
    $panelIsToday = $day->date->isSameDay($serverNow);
@endphp

<div class="agenda-day-panel"
     data-day-id="{{ $day->id }}"
     data-day-index="{{ $dayIndex }}"
     data-is-today="{{ $panelIsToday ? '1' : '0' }}"
     data-day-date="{{ $day->date->toDateString() }}">
    <div class="day-status alert alert-secondary py-2 mb-3 small @if(! $panelIsToday) d-none @endif"
         role="status"
         @if(! $panelIsToday) hidden @endif></div>

    <div class="agenda-schedule" data-timezone="{{ $settings->timezone }}">
        @foreach ($day->timeSlots as $slot)
            @php
                $start = \Illuminate\Support\Str::substr($slot->starts_at, 0, 5);
                $end = \Illuminate\Support\Str::substr($slot->ends_at, 0, 5);
            @endphp
            <section class="card mb-3 slot-card border-0 shadow-sm"
                     data-start="{{ $start }}"
                     data-end="{{ $end }}">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <span class="fw-semibold text-truncate">{{ $day->label }} · {{ $start }} – {{ $end }}</span>
                    <span class="badge rounded-pill text-bg-warning slot-badge d-none">Nu</span>
                </div>
                <ul class="list-group list-group-flush">
                    @forelse ($slot->lessons as $lesson)
                        <li class="list-group-item lesson-item"
                            data-group-id="{{ $lesson->lesson_group_id ?? '' }}">
                            <div class="fw-semibold">{{ $lesson->title }}</div>
                            <div class="small text-muted mt-1 d-flex align-items-center gap-2 flex-wrap lesson-instructor-meta">
                                @include('partials.instructor-avatars', ['instructor' => $lesson->instructor])
                                <span>
                                    {{ $lesson->instructor?->name ?? '—' }}
                                    · {{ $lesson->dance_style->label() }}
                                    @if ($lesson->location)
                                        · {{ $lesson->location->name }}
                                    @endif
                                </span>
                            </div>
                            <button type="button"
                                    class="badge rounded-pill lesson-group-label mt-2 border-0 d-inline-flex align-items-center gap-1"
                                    data-pick-group-id="{{ $lesson->lesson_group_id ?? '' }}"
                                    @if($lesson->lessonGroup) aria-label="Kies lesgroep {{ $lesson->lessonGroup->name }}" @else aria-label="Alle lessen tonen" @endif>
                                <i class="bi bi-hand-index-thumb lesson-group-label-icon" aria-hidden="true"></i>
                                <span>
                                    @if ($lesson->lessonGroup)
                                        {{ $lesson->lessonGroup->name }}
                                    @else
                                        Iedereen
                                    @endif
                                </span>
                            </button>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Geen lessen in dit blok.</li>
                    @endforelse
                </ul>
            </section>
        @endforeach
    </div>
</div>