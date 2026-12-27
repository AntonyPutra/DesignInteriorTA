{{-- Portfolio Card Component (Minimalist, Elegant & Luxury Design) --}}
@props(['portfolio'])

<article class="project-card portfolio-item-card card-visible group flex flex-col h-full rounded-2xl border p-3 transition-all duration-300 hover:-translate-y-1"
         style="background-color: var(--card-bg); border-color: var(--card-border); box-shadow: var(--card-shadow);">
    <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="project-card-link flex flex-col h-full" aria-label="{{ $portfolio->title }}">
        <div class="project-image aspect-[4/3] w-full overflow-hidden rounded-xl relative">
            <img src="{{ $portfolio->image_url }}"
                 alt="{{ $portfolio->title }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                 loading="lazy" />

            <div class="card-badges">
                @if($portfolio->category)
                    <span class="card-badge-cat">{{ $portfolio->category->name }}</span>
                @endif
                @if($portfolio->year)
                    <span class="card-badge-year">{{ $portfolio->year }}</span>
                @endif
            </div>

            <div class="card-overlay">
                <span class="card-overlay-label">
                    <span data-i18n="portfolio.overlay">Selengkapnya</span>
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M3 8H13M13 8L8.5 3.5M13 8L8.5 12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </div>
        </div>

        <div class="project-meta flex flex-col flex-1 justify-between pt-3.5 pb-1 px-1 text-left">
            <h3 class="project-card-title w-full line-clamp-2 text-left"
                data-lang-id="{{ $portfolio->title }}"
                data-lang-en="{{ $portfolio->localizedTitle('en') }}">{{ $portfolio->localizedTitle() }}</h3>

            @if($portfolio->location || $portfolio->project_type || $portfolio->room_type)
            <div class="flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs mt-2.5 text-left" style="color: var(--muted);">
                @if($portfolio->location)
                    <span class="project-meta-loc inline-flex items-center gap-1.5 text-left">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>{{ $portfolio->location }}</span>
                    </span>
                @endif

                @if($portfolio->location && ($portfolio->project_type || $portfolio->room_type))
                    <span aria-hidden="true" class="opacity-50">&bull;</span>
                @endif

                @if($portfolio->project_type || $portfolio->room_type)
                    @php
                        $rawType = $portfolio->project_type ?? $portfolio->room_type;
                        $typeId = match($rawType) {
                            'Residential' => 'Hunian (Residential)',
                            'Commercial'  => 'Komersial (Commercial)',
                            default       => $rawType,
                        };
                    @endphp
                    <span class="project-meta-type text-left"
                          data-lang-id="{{ $typeId }}"
                          data-lang-en="{{ $rawType }}">{{ $rawType }}</span>
                @endif
            </div>
            @endif
        </div>
    </a>
</article>
