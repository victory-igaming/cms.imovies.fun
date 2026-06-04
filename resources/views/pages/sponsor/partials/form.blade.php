@php
    $isEdit = isset($sponsor) && $sponsor;
@endphp

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text"
               name="title"
               class="form-control"
               value="{{ old('title', $sponsor->title ?? '') }}"
               placeholder="Premium Streaming"
               required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Subtitle</label>
        <input type="text"
               name="subtitle"
               class="form-control"
               value="{{ old('subtitle', $sponsor->subtitle ?? '') }}"
               placeholder="Enjoy ultra HD streaming experience.">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description"
              class="form-control"
              rows="3"
              placeholder="Optional longer description">{{ old('description', $sponsor->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Sponsor Image</label>
        <input type="file" name="image" class="form-control" accept="image/*">

        @if($isEdit && $sponsor->image_url)
            <div class="mt-2">
                <img src="{{ $sponsor->image_url }}"
                     class="rounded border"
                     style="width: 160px; height: 90px; object-fit: cover;">
            </div>
        @endif
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Target URL</label>
        <input type="url"
               name="target_url"
               class="form-control"
               value="{{ old('target_url', $sponsor->target_url ?? '') }}"
               placeholder="https://example.com">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Badge Text</label>
        <input type="text"
               name="badge_text"
               class="form-control"
               value="{{ old('badge_text', $sponsor->badge_text ?? '') }}"
               placeholder="Sponsored">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">CTA Text</label>
        <input type="text"
               name="cta_text"
               class="form-control"
               value="{{ old('cta_text', $sponsor->cta_text ?? '') }}"
               placeholder="Watch Now">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Gradient From</label>
        <input type="color"
               name="gradient_from"
               class="form-control form-control-color"
               value="{{ old('gradient_from', $sponsor->gradient_from ?? '#06b6d4') }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Gradient To</label>
        <input type="color"
               name="gradient_to"
               class="form-control form-control-color"
               value="{{ old('gradient_to', $sponsor->gradient_to ?? '#2563eb') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Display Order</label>
        <input type="number"
               name="display_order"
               class="form-control"
               value="{{ old('display_order', $sponsor->display_order ?? 0) }}">
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            <option value="1" {{ old('status', $sponsor->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
            <option value="0" {{ old('status', $sponsor->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>
</div>