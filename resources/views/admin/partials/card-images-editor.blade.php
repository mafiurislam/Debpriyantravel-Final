@php
  $defaultSlots = [
    'assets/images/sedan.jpg',
    'assets/images/suv.jpg',
    'assets/images/tempo-large.jpg',
    'assets/images/bus-banner.webp',
    'assets/images/banners/slide-luxury-bus.jpg',
  ];
  $currentImages = ($model && $model->exists) ? $model->slider_images : $defaultSlots;
@endphp

<div class="col-12 mt-3">
  <div class="p-3 border rounded-4 bg-light">
    <input type="hidden" name="image_list_submitted" value="1">
    <input type="hidden" name="image" id="primaryImageSyncInput" value="{{ old('image', $currentImages[0] ?? 'assets/images/sedan.jpg') }}">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <div>
        <h6 class="fw-bold text-dark mb-0">
          <i class="fa-solid fa-images text-primary me-1"></i>
          Card Auto-Sliding Images (Minimum 5 Images)
        </h6>
        <small class="text-muted">These images will automatically slide one after another inside this card on the website. You can change/replace, reorder, delete, or add new images below.</small>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="badge {{ count($currentImages) >= 5 ? 'bg-success' : 'bg-warning text-dark' }} rounded-pill px-3 py-2" id="slideCountBadge">
          <i class="fa-solid fa-layer-group me-1"></i> <span id="slideCountNum">{{ count($currentImages) }}</span> Slider Images
        </span>
        @if($model && $model->exists)
          <a href="{{ route('admin.card-images.index', ['section' => $sectionKey]) }}#card-{{ $sectionKey }}-{{ $model->id }}" class="btn btn-sm btn-outline-primary rounded-pill">
            <i class="fa-solid fa-sliders me-1"></i> Open in Dedicated Image Manager
          </a>
        @endif
      </div>
    </div>

    <!-- Existing / Active Slide Images Grid -->
    <div class="row g-3" id="cardSliderImagesContainer">
      @foreach($currentImages as $idx => $imgPath)
      <div class="col-md-6 col-lg-4 card-slide-slot" data-slot-index="{{ $idx }}">
        <div class="card h-100 border shadow-sm rounded-3 overflow-hidden bg-white">
          <div class="position-relative bg-dark bg-opacity-10" style="height: 125px;">
            <img src="{{ asset($imgPath) }}" alt="Slide {{ $idx + 1 }}" class="w-100 h-100 slot-preview-img" style="object-fit: cover;">
            <span class="badge bg-primary position-absolute top-0 start-0 m-2 shadow-sm slide-number-badge">
              Slide #{{ $idx + 1 }}
            </span>
            <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle shadow-sm btn-remove-slide-slot" title="Delete this slide image">
              <i class="fa-solid fa-trash-can"></i>
            </button>
          </div>
          <div class="card-body p-2">
            <label class="form-label small fw-semibold mb-1 text-muted">Upload New Photo to Replace:</label>
            <input type="file" name="replace_image_files[{{ $idx }}]" class="form-control form-control-sm mb-2 slot-file-input" accept="image/*">
            <label class="form-label small fw-semibold mb-1 text-muted">Or Edit Image Path:</label>
            <input type="text" name="existing_images[{{ $idx }}]" class="form-control form-control-sm slot-path-input" value="{{ $imgPath }}" placeholder="assets/images/sedan.jpg">
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Add New Images Section -->
    <div class="row g-3 mt-2 pt-3 border-top">
      <div class="col-md-6">
        <label class="form-label fw-semibold small text-dark mb-1">
          <i class="fa-solid fa-cloud-arrow-up text-primary me-1"></i> Upload Additional Slider Images (Multiple Allowed)
        </label>
        <input type="file" name="slider_image_files[]" class="form-control form-control-sm" accept="image/*" multiple>
        <small class="text-muted">Hold Ctrl / Shift to select and upload multiple photos at once.</small>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold small text-dark mb-1">
          <i class="fa-solid fa-plus-circle text-success me-1"></i> Add New Slide Slot or Pick from Library
        </label>
        <div class="input-group input-group-sm">
          <select id="libraryImageSelect" class="form-select">
            <option value="assets/images/sedan.jpg">Sedan Car (sedan.jpg)</option>
            <option value="assets/images/suv.jpg">Innova SUV (suv.jpg)</option>
            <option value="assets/images/tempo-large.jpg">Tempo Traveller (tempo-large.jpg)</option>
            <option value="assets/images/bus-banner.webp">Luxury Bus Banner (bus-banner.webp)</option>
            <option value="assets/images/banners/sujata-bus-banner.jpg">All India Bus Service (sujata-bus-banner.jpg)</option>
            <option value="assets/images/banners/slide-luxury-bus.jpg">Luxury AC Coach (slide-luxury-bus.jpg)</option>
            <option value="assets/images/banners/slide-tourist-coach.jpg">Tourist Coach (slide-tourist-coach.jpg)</option>
            <option value="assets/images/banners/slide-travel-fleet.jpg">Complete Travel Fleet (slide-travel-fleet.jpg)</option>
            <option value="assets/images/fleet/tempo-9-seater.jpg">9 Seater Tempo (tempo-9-seater.jpg)</option>
            <option value="assets/images/fleet/tempo-12-seater.webp">12 Seater Tempo (tempo-12-seater.webp)</option>
            <option value="assets/images/fleet/tempo-16-seater.webp">16 Seater Tempo (tempo-16-seater.webp)</option>
            <option value="assets/images/fleet/tempo-20-seater.webp">20 Seater Tempo (tempo-20-seater.webp)</option>
            <option value="assets/images/fleet/tempo-26-seater.webp">26 Seater Tempo (tempo-26-seater.webp)</option>
            <option value="assets/images/pkg-airport.jpg">Airport Transfer (pkg-airport.jpg)</option>
            <option value="assets/images/pkg-citytour.jpg">Kolkata City Tour (pkg-citytour.jpg)</option>
            <option value="assets/images/pkg-digha.jpg">Digha Beach Tour (pkg-digha.jpg)</option>
            <option value="assets/images/pkg-sundarban.jpg">Sundarbans Safari (pkg-sundarban.jpg)</option>
            <option value="assets/images/pkg-mayapur.jpg">Mayapur ISKCON Tour (pkg-mayapur.jpg)</option>
            <option value="assets/images/kolkata-tour.webp">Darjeeling / Heritage Tour (kolkata-tour.webp)</option>
          </select>
          <button type="button" class="btn btn-success fw-semibold" id="btnAddLibrarySlide">
            <i class="fa-solid fa-plus me-1"></i> Add Slide
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

@section('scripts')
@parent
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('cardSliderImagesContainer');
    const countNum = document.getElementById('slideCountNum');
    const countBadge = document.getElementById('slideCountBadge');
    const primarySync = document.getElementById('primaryImageSyncInput');
    const btnAddSlide = document.getElementById('btnAddLibrarySlide');
    const librarySelect = document.getElementById('libraryImageSelect');
    let nextSlotCounter = {{ count($currentImages) + 10 }};

    function refreshSlideNumbers() {
      if (!container) return;
      const slots = container.querySelectorAll('.card-slide-slot');
      slots.forEach((slot, index) => {
        const badge = slot.querySelector('.slide-number-badge');
        if (badge) badge.textContent = 'Slide #' + (index + 1);
      });
      if (countNum) countNum.textContent = slots.length;
      if (countBadge) {
        countBadge.className = 'badge rounded-pill px-3 py-2 ' + (slots.length >= 5 ? 'bg-success' : 'bg-warning text-dark');
      }
      const firstPathInput = container.querySelector('.slot-path-input');
      if (firstPathInput && primarySync) {
        primarySync.value = firstPathInput.value;
      }
    }

    if (container) {
      container.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.btn-remove-slide-slot');
        if (removeBtn) {
          const slots = container.querySelectorAll('.card-slide-slot');
          if (slots.length <= 1) {
            alert('At least 1 image is required in the card. You can replace it instead.');
            return;
          }
          const slot = removeBtn.closest('.card-slide-slot');
          if (slot) {
            slot.remove();
            refreshSlideNumbers();
          }
        }
      });

      container.addEventListener('change', function (e) {
        if (e.target.classList.contains('slot-file-input') && e.target.files && e.target.files[0]) {
          const slot = e.target.closest('.card-slide-slot');
          const img = slot ? slot.querySelector('.slot-preview-img') : null;
          if (img) {
            img.src = URL.createObjectURL(e.target.files[0]);
          }
        }
        if (e.target.classList.contains('slot-path-input')) {
          refreshSlideNumbers();
        }
      });
    }

    if (btnAddSlide && container && librarySelect) {
      btnAddSlide.addEventListener('click', function () {
        const selectedPath = librarySelect.value || 'assets/images/sedan.jpg';
        const idx = nextSlotCounter++;
        const assetBase = "{{ asset('') }}";
        const col = document.createElement('div');
        col.className = 'col-md-6 col-lg-4 card-slide-slot';
        col.setAttribute('data-slot-index', idx);
        col.innerHTML = `
          <div class="card h-100 border shadow-sm rounded-3 overflow-hidden bg-white">
            <div class="position-relative bg-dark bg-opacity-10" style="height: 125px;">
              <img src="${assetBase}${selectedPath}" alt="New Slide" class="w-100 h-100 slot-preview-img" style="object-fit: cover;">
              <span class="badge bg-primary position-absolute top-0 start-0 m-2 shadow-sm slide-number-badge">Slide</span>
              <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle shadow-sm btn-remove-slide-slot" title="Delete this slide image">
                <i class="fa-solid fa-trash-can"></i>
              </button>
            </div>
            <div class="card-body p-2">
              <label class="form-label small fw-semibold mb-1 text-muted">Upload New Photo to Replace:</label>
              <input type="file" name="replace_image_files[${idx}]" class="form-control form-control-sm mb-2 slot-file-input" accept="image/*">
              <label class="form-label small fw-semibold mb-1 text-muted">Or Edit Image Path:</label>
              <input type="text" name="existing_images[${idx}]" class="form-control form-control-sm slot-path-input" value="${selectedPath}">
            </div>
          </div>
        `;
        container.appendChild(col);
        refreshSlideNumbers();
      });
    }
  });
</script>
@endsection
