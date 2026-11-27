@extends('admin.layout')

@section('title', 'Card Image Sliders CRUD')
@section('page_title', 'Card Image Sliders Management (Add / Edit / Delete)')

@section('content')

@php
  $sections = [
    'service' => [
      'label' => 'Core Services Cards',
      'icon' => 'fa-solid fa-car-side',
      'badge_color' => 'primary',
      'items' => $services,
      'title_field' => 'title',
      'subtitle_field' => 'bengali_subtitle',
      'edit_route' => 'admin.services.edit',
    ],
    'specialization' => [
      'label' => 'Travel Categories / Specializations Cards',
      'icon' => 'fa-solid fa-layer-group',
      'badge_color' => 'info',
      'items' => $specializations,
      'title_field' => 'title',
      'subtitle_field' => 'bengali_subtitle',
      'edit_route' => 'admin.specializations.edit',
    ],
    'vehicle' => [
      'label' => 'Fleet / Vehicles Cards',
      'icon' => 'fa-solid fa-van-shuttle',
      'badge_color' => 'warning',
      'items' => $vehicles,
      'title_field' => 'name',
      'subtitle_field' => 'capacity',
      'edit_route' => 'admin.vehicles.edit',
    ],
    'package' => [
      'label' => 'Tour Packages Cards',
      'icon' => 'fa-solid fa-suitcase-rolling',
      'badge_color' => 'success',
      'items' => $packages,
      'title_field' => 'name',
      'subtitle_field' => 'bengali_name',
      'edit_route' => 'admin.packages.edit',
    ],
  ];

  $totalCards = $services->count() + $specializations->count() + $vehicles->count() + $packages->count();
  $totalSlideImages = $services->sum(fn($i) => count($i->slider_images))
    + $specializations->sum(fn($i) => count($i->slider_images))
    + $vehicles->sum(fn($i) => count($i->slider_images))
    + $packages->sum(fn($i) => count($i->slider_images));
@endphp

<!-- Top Summary & Section Filter Tabs -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
  <div class="row align-items-center g-3">
    <div class="col-lg-7">
      <h5 class="fw-bold text-dark mb-1">
        <i class="fa-solid fa-film text-primary me-2"></i> Website Card Sliding Images Control Center (Full CRUD)
      </h5>
      <p class="text-muted small mb-0">
        Control every design card's automatic sliding images across the entire website. Add new images, change/replace existing images, reorder slides, or delete images from any card.
      </p>
    </div>
    <div class="col-lg-5 text-lg-end">
      <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-2 rounded-pill me-2">
        <i class="fa-solid fa-grip me-1"></i> {{ $totalCards }} Total Website Cards
      </span>
      <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill">
        <i class="fa-solid fa-images me-1"></i> {{ $totalSlideImages }} Active Sliding Images
      </span>
    </div>
  </div>

  <!-- Filter Pills -->
  <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
    <a href="{{ route('admin.card-sliders.index') }}"
      class="btn btn-sm rounded-pill px-3 {{ $activeSection === 'all' ? 'btn-primary fw-bold' : 'btn-outline-secondary' }}">
      <i class="fa-solid fa-border-all me-1"></i> All Card Sections ({{ $totalCards }})
    </a>
    @foreach($sections as $typeKey => $sec)
    <a href="{{ route('admin.card-sliders.index', ['type' => $typeKey]) }}"
      class="btn btn-sm rounded-pill px-3 {{ $activeSection === $typeKey ? 'btn-primary fw-bold' : 'btn-outline-secondary' }}">
      <i class="{{ $sec['icon'] }} me-1"></i> {{ $sec['label'] }} ({{ $sec['items']->count() }})
    </a>
    @endforeach
  </div>
</div>

<!-- Datalist of existing library images for quick path selection -->
<datalist id="libraryImagePathsList">
  @foreach($availableImages as $imgPath)
    <option value="{{ $imgPath }}">
  @endforeach
</datalist>

<!-- Sections Loop -->
@foreach($sections as $typeKey => $sec)
  @if($activeSection === 'all' || $activeSection === $typeKey)
  <div class="mb-5">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h5 class="fw-bold text-dark mb-0">
        <i class="{{ $sec['icon'] }} text-primary me-2"></i> {{ $sec['label'] }}
      </h5>
      <span class="badge bg-dark rounded-pill px-3 py-2">{{ $sec['items']->count() }} Cards</span>
    </div>

    <div class="row g-4">
      @foreach($sec['items'] as $cardItem)
      @php
        $slides = $cardItem->slider_images;
        $cardTitle = $cardItem->{$sec['title_field']};
        $cardSubtitle = $cardItem->{$sec['subtitle_field']};
        $isFocused = ($activeSection === $typeKey && (int) $focusId === (int) $cardItem->id);
      @endphp
      <div class="col-12" id="card-{{ $typeKey }}-{{ $cardItem->id }}">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white {{ $isFocused ? 'border border-2 border-primary' : '' }}">
          <!-- Card Header -->
          <div class="p-3 px-4 bg-light border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
              <span class="badge bg-{{ $sec['badge_color'] }} me-2">{{ $sec['label'] }}</span>
              <strong class="fs-6 text-dark">{{ $cardTitle }}</strong>
              @if($cardSubtitle)
                <span class="text-muted small ms-2">({{ $cardSubtitle }})</span>
              @endif
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge {{ count($slides) >= 5 ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3 py-2">
                <i class="fa-solid fa-images me-1"></i> {{ count($slides) }} Sliding Images {{ count($slides) >= 5 ? '(5+ Min Met)' : '(Add more to reach 5)' }}
              </span>
              <a href="{{ route($sec['edit_route'], $cardItem) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Card Text/Details
              </a>
            </div>
          </div>

          <!-- Card Body: Current Sliding Images Grid + Edit/Delete Controls -->
          <div class="p-4">
            <div class="row g-3 mb-4">
              @foreach($slides as $idx => $imgPath)
              <div class="col-xl-4 col-md-6">
                <div class="p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                  <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <span class="badge bg-dark rounded-pill">Slide #{{ $idx + 1 }} {{ $idx === 0 ? '(Primary)' : '' }}</span>
                      <div class="d-flex align-items-center gap-1">
                        <!-- Move Up -->
                        @if($idx > 0)
                        <form action="{{ route('admin.card-sliders.images.update', [$typeKey, $cardItem->id, $idx]) }}" method="POST" class="d-inline">
                          @csrf
                          @method('PUT')
                          <input type="hidden" name="move" value="up">
                          <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Move Slide Left/Up">
                            <i class="fa-solid fa-arrow-left"></i>
                          </button>
                        </form>
                        @endif

                        <!-- Move Down -->
                        @if($idx < count($slides) - 1)
                        <form action="{{ route('admin.card-sliders.images.update', [$typeKey, $cardItem->id, $idx]) }}" method="POST" class="d-inline">
                          @csrf
                          @method('PUT')
                          <input type="hidden" name="move" value="down">
                          <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Move Slide Right/Down">
                            <i class="fa-solid fa-arrow-right"></i>
                          </button>
                        </form>
                        @endif

                        <!-- Delete This Slide Image -->
                        <form action="{{ route('admin.card-sliders.images.destroy', [$typeKey, $cardItem->id, $idx]) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete Slide #{{ $idx + 1 }} from {{ addslashes($cardTitle) }}?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Delete Image">
                            <i class="fa-solid fa-trash"></i> Delete
                          </button>
                        </form>
                      </div>
                    </div>

                    <!-- Thumbnail Preview -->
                    <div class="mb-2 rounded-3 overflow-hidden border bg-white text-center" style="height: 135px;">
                      <img src="{{ asset($imgPath) }}" alt="{{ $cardTitle }} - Slide {{ $idx + 1 }}"
                        style="width: 100%; height: 100%; object-fit: cover;"
                        onerror="this.src='{{ asset('assets/images/sedan.jpg') }}'">
                    </div>
                  </div>

                  <!-- Inline Update / Replace Form for This Slide -->
                  <form action="{{ route('admin.card-sliders.images.update', [$typeKey, $cardItem->id, $idx]) }}" method="POST" enctype="multipart/form-data" class="mt-2 pt-2 border-top">
                    @csrf
                    @method('PUT')
                    <div class="mb-2">
                      <label class="form-label small text-muted mb-1">Change Image Path or Select Library Image:</label>
                      <input type="text" name="image_path" list="libraryImagePathsList" class="form-control form-control-sm"
                        value="{{ $imgPath }}" placeholder="assets/images/sedan.jpg">
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <input type="file" name="image_file" class="form-control form-control-sm" accept="image/*" title="Upload new replacement image">
                      <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 flex-shrink-0">
                        <i class="fa-solid fa-rotate me-1"></i> Update
                      </button>
                    </div>
                  </form>
                </div>
              </div>
              @endforeach
            </div>

            <!-- Add New Image(s) to This Card Form (CREATE) -->
            <div class="p-3 rounded-3 bg-primary bg-opacity-10 border border-primary border-opacity-25">
              <form action="{{ route('admin.card-sliders.images.store', [$typeKey, $cardItem->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-2 align-items-end">
                  <div class="col-md-5">
                    <label class="form-label small fw-bold text-dark mb-1">
                      <i class="fa-solid fa-plus-circle text-primary me-1"></i> Upload New Image(s) to "{{ $cardTitle }}"
                    </label>
                    <input type="file" name="image_files[]" class="form-control form-control-sm bg-white" accept="image/*" multiple>
                  </div>
                  <div class="col-md-5">
                    <label class="form-label small fw-bold text-dark mb-1">
                      Or Add by Image Path / Pick Existing Image
                    </label>
                    <input type="text" name="image_path" list="libraryImagePathsList" class="form-control form-control-sm bg-white"
                      placeholder="Select or type e.g. assets/images/suv.jpg">
                  </div>
                  <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill fw-semibold py-2">
                      <i class="fa-solid fa-plus me-1"></i> Add Slide
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endif
@endforeach

@endsection
