@extends('admin.layout')

@section('title', 'Core Services')
@section('page_title', 'Core Services Management')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <div>
    <h5 class="fw-bold mb-0">Debpriyan Transport &amp; Rental Services</h5>
    <small class="text-muted">Manage the core service cards and their 5+ automatic sliding images (All India Ticket Booking, Car Rental, Govt Office Travel, etc.)</small>
  </div>
  <div class="d-flex gap-2">
    <a href="{{ route('admin.card-sliders.index', ['type' => 'service']) }}" class="btn btn-outline-primary rounded-pill">
      <i class="fa-solid fa-images me-1"></i> Manage All Service Card Sliders
    </a>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary rounded-pill">
      <i class="fa-solid fa-plus me-1"></i> Add New Service
    </a>
  </div>
</div>

<div class="table-card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th class="ps-4">Order</th>
          <th>Sliding Images (5+)</th>
          <th>Service Title &amp; Bengali Subtitle</th>
          <th>Category</th>
          <th>Status</th>
          <th class="text-end pe-4">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($services as $service)
        @php $slides = $service->slider_images; @endphp
        <tr>
          <td class="ps-4 fw-bold text-muted">#{{ $service->sort_order }}</td>
          <td>
            <div class="d-flex align-items-center gap-1 flex-wrap">
              @foreach(array_slice($slides, 0, 5) as $sImg)
                <img src="{{ asset($sImg) }}" alt="Slide" class="rounded border" style="width: 38px; height: 28px; object-fit: cover;">
              @endforeach
              <span class="badge bg-primary rounded-pill ms-1">{{ count($slides) }} Slides</span>
            </div>
          </td>
          <td>
            <div class="fw-bold text-dark"><i class="{{ $service->icon ?: 'fa-solid fa-car' }} text-primary me-1"></i> {{ $service->title }}</div>
            <small class="text-primary">{{ $service->bengali_subtitle }}</small>
          </td>
          <td>
            <span class="badge bg-light text-dark border">{{ $service->category }}</span>
          </td>
          <td>
            @if($service->is_active)
              <span class="badge bg-success">Active</span>
            @else
              <span class="badge bg-secondary">Inactive</span>
            @endif
          </td>
          <td class="text-end pe-4">
            <a href="{{ route('admin.card-sliders.index', ['type' => 'service', 'id' => $service->id]) }}" class="btn btn-sm btn-outline-info rounded-pill me-1" title="Manage Sliding Images">
              <i class="fa-solid fa-images me-1"></i> Slider ({{ count($slides) }})
            </a>
            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary rounded-circle me-1" title="Edit">
              <i class="fa-solid fa-pen"></i>
            </a>
            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Delete">
                <i class="fa-solid fa-trash"></i>
              </button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="text-center py-4 text-muted">No services found. Click "Add New Service" to create one.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

@endsection
