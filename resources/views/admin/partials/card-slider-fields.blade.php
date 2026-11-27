@php
  $currentSlides = old('slider_images', $model->exists ? $model->slider_images : \App\Models\Service::defaultFallbackImages());
  if (!is_array($currentSlides) || empty($currentSlides)) {
      $currentSlides = \App\Models\Service::defaultFallbackImages();
  }
@endphp

<div class="col-12 mt-3">
  <div class="p-3 rounded-4 border bg-light">
    <input type="hidden" name="slider_images_submitted" value="1">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
      <div>
        <h6 class="fw-bold text-primary mb-1">
          <i class="fa-solid fa-images me-1"></i> Card Automatic Sliding Images (Minimum 5 Images Recommended)
        </h6>
        <small class="text-muted">These images will automatically slide one after another inside this card on the website. You can add, edit/replace, reorder, or delete any slide image below.</small>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary rounded-pill px-3 py-2" id="slideCountBadge">{{ count($currentSlides) }} Sliding Images</span>
        @if($model->exists && isset($sectionType))
          <a href="{{ route('admin.card-sliders.index', ['type' => $sectionType, 'id' => $model->id]) }}" class="btn btn-sm btn-outline-primary rounded-pill">
            <i class="fa-solid fa-sliders me-1"></i> Open Full Slider CRUD
          </a>
        @endif
      </div>
    </div>

    <!-- Existing / Editable Slide Rows -->
    <div id="cardSliderRowsContainer" class="d-flex flex-column gap-2 mb-3">
      @foreach($currentSlides as $idx => $slidePath)
      <div class="card-slider-row p-2 bg-white rounded-3 border shadow-xs d-flex flex-wrap align-items-center gap-3" data-slide-row>
        <div class="d-flex align-items-center gap-2">
          <span class="badge bg-dark rounded-pill slide-index-badge">Slide #{{ $idx + 1 }}</span>
          <img src="{{ asset($slidePath) }}" alt="Slide {{ $idx + 1 }}" class="rounded border slide-thumb-preview"
            style="width: 72px; height: 48px; object-fit: cover;" onerror="this.src='{{ asset('assets/images/sedan.jpg') }}'">
        </div>

        <div class="flex-grow-1" style="min-width: 220px;">
          <label class="form-label small text-muted mb-1">Image Path (Edit path directly)</label>
          <input type="text" name="slider_images[{{ $idx }}]" class="form-control form-control-sm slide-path-input"
            value="{{ $slidePath }}" placeholder="assets/images/sedan.jpg"
            oninput="this.closest('[data-slide-row]').querySelector('.slide-thumb-preview').src = '{{ asset('') }}' + this.value">
        </div>

        <div style="min-width: 210px;">
          <label class="form-label small text-muted mb-1">Or Upload Replacement Image</label>
          <input type="file" name="replace_slider_files[{{ $idx }}]" class="form-control form-control-sm" accept="image/*">
        </div>

        <div class="d-flex align-items-center gap-1 ms-auto pt-3">
          <button type="button" class="btn btn-sm btn-outline-secondary" title="Move Up" onclick="moveSlideRow(this, -1)">
            <i class="fa-solid fa-arrow-up"></i>
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary" title="Move Down" onclick="moveSlideRow(this, 1)">
            <i class="fa-solid fa-arrow-down"></i>
          </button>
          <button type="button" class="btn btn-sm btn-outline-danger" title="Delete Slide Image" onclick="removeSlideRow(this)">
            <i class="fa-solid fa-trash"></i>
          </button>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Add More Slides Controls -->
    <div class="row g-3 pt-2 border-top align-items-end">
      <div class="col-md-6">
        <label class="form-label fw-semibold small text-dark mb-1">
          <i class="fa-solid fa-cloud-arrow-up text-primary me-1"></i> Upload New Sliding Image(s) (Multiple Allowed)
        </label>
        <input type="file" name="new_slider_files[]" class="form-control form-control-sm" accept="image/*" multiple>
        <small class="text-muted">You can select multiple photos at once to append to this card's slider.</small>
      </div>

      <div class="col-md-6 d-flex flex-wrap gap-2 justify-content-md-end">
        <button type="button" class="btn btn-sm btn-success rounded-pill px-3" onclick="addNewSlideRow('assets/images/sedan.jpg')">
          <i class="fa-solid fa-plus me-1"></i> Add Another Slide Image Row
        </button>
      </div>
    </div>
  </div>
</div>

<script>
  function reindexSlideRows() {
    const container = document.getElementById('cardSliderRowsContainer');
    if (!container) return;
    const rows = container.querySelectorAll('[data-slide-row]');
    rows.forEach((row, index) => {
      const badge = row.querySelector('.slide-index-badge');
      if (badge) badge.textContent = 'Slide #' + (index + 1);
      const pathInput = row.querySelector('input[type="text"]');
      if (pathInput) pathInput.name = 'slider_images[' + index + ']';
      const fileInput = row.querySelector('input[type="file"]');
      if (fileInput) fileInput.name = 'replace_slider_files[' + index + ']';
    });
    const countBadge = document.getElementById('slideCountBadge');
    if (countBadge) countBadge.textContent = rows.length + ' Sliding Images';
  }

  function removeSlideRow(btn) {
    const container = document.getElementById('cardSliderRowsContainer');
    const rows = container.querySelectorAll('[data-slide-row]');
    if (rows.length <= 1) {
      alert('At least 1 image is required for the card.');
      return;
    }
    btn.closest('[data-slide-row]').remove();
    reindexSlideRows();
  }

  function moveSlideRow(btn, direction) {
    const row = btn.closest('[data-slide-row]');
    const container = document.getElementById('cardSliderRowsContainer');
    if (direction === -1 && row.previousElementSibling) {
      container.insertBefore(row, row.previousElementSibling);
    } else if (direction === 1 && row.nextElementSibling) {
      container.insertBefore(row.nextElementSibling, row);
    }
    reindexSlideRows();
  }

  function addNewSlideRow(defaultPath) {
    const container = document.getElementById('cardSliderRowsContainer');
    const idx = container.querySelectorAll('[data-slide-row]').length;
    const baseAsset = "{{ asset('') }}";
    const row = document.createElement('div');
    row.className = 'card-slider-row p-2 bg-white rounded-3 border shadow-xs d-flex flex-wrap align-items-center gap-3';
    row.setAttribute('data-slide-row', '');
    row.innerHTML = `
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-dark rounded-pill slide-index-badge">Slide #${idx + 1}</span>
        <img src="${baseAsset}${defaultPath}" alt="Slide ${idx + 1}" class="rounded border slide-thumb-preview"
          style="width: 72px; height: 48px; object-fit: cover;">
      </div>
      <div class="flex-grow-1" style="min-width: 220px;">
        <label class="form-label small text-muted mb-1">Image Path (Edit path directly)</label>
        <input type="text" name="slider_images[${idx}]" class="form-control form-control-sm slide-path-input"
          value="${defaultPath}" placeholder="assets/images/sedan.jpg"
          oninput="this.closest('[data-slide-row]').querySelector('.slide-thumb-preview').src = '${baseAsset}' + this.value">
      </div>
      <div style="min-width: 210px;">
        <label class="form-label small text-muted mb-1">Or Upload Image File</label>
        <input type="file" name="replace_slider_files[${idx}]" class="form-control form-control-sm" accept="image/*">
      </div>
      <div class="d-flex align-items-center gap-1 ms-auto pt-3">
        <button type="button" class="btn btn-sm btn-outline-secondary" title="Move Up" onclick="moveSlideRow(this, -1)">
          <i class="fa-solid fa-arrow-up"></i>
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" title="Move Down" onclick="moveSlideRow(this, 1)">
          <i class="fa-solid fa-arrow-down"></i>
        </button>
        <button type="button" class="btn btn-sm btn-outline-danger" title="Delete Slide Image" onclick="removeSlideRow(this)">
          <i class="fa-solid fa-trash"></i>
        </button>
      </div>
    `;
    container.appendChild(row);
    reindexSlideRows();
  }
</script>
