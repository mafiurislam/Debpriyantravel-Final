@php
  $slides = !empty($images) && is_array($images) ? array_values($images) : \App\Models\Service::defaultFallbackImages();
  $sliderId = $carouselId ?? ('cardCarousel-' . uniqid());
  $slideInterval = $interval ?? 2600;
@endphp

<div id="{{ $sliderId }}" class="carousel slide card-image-carousel h-100 w-100" data-bs-ride="carousel" data-bs-interval="{{ $slideInterval }}" data-bs-pause="false" data-bs-wrap="true">
  @if(count($slides) > 1)
  <div class="carousel-indicators card-carousel-indicators">
    @foreach($slides as $idx => $imgPath)
    <button type="button" data-bs-target="#{{ $sliderId }}" data-bs-slide-to="{{ $idx }}"
      class="{{ $idx === 0 ? 'active' : '' }}" aria-current="{{ $idx === 0 ? 'true' : 'false' }}"
      aria-label="Slide {{ $idx + 1 }}"></button>
    @endforeach
  </div>
  @endif

  <div class="carousel-inner h-100 w-100">
    @foreach($slides as $idx => $imgPath)
    <div class="carousel-item h-100 w-100 {{ $idx === 0 ? 'active' : '' }}">
      <img src="{{ asset($imgPath) }}" class="d-block w-100 h-100 card-slider-img" alt="{{ $alt ?? 'Card Image' }} - Slide {{ $idx + 1 }}">
    </div>
    @endforeach
  </div>

  @if(count($slides) > 1)
  <button class="carousel-control-prev card-carousel-control" type="button" data-bs-target="#{{ $sliderId }}" data-bs-slide="prev" aria-label="Previous Slide">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  </button>
  <button class="carousel-control-next card-carousel-control" type="button" data-bs-target="#{{ $sliderId }}" data-bs-slide="next" aria-label="Next Slide">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
  </button>
  @endif
</div>
