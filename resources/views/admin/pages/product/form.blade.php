@include('admin.flash-msg')

<div class="row g-4">
    <!-- Left Column: Main Product Details -->
    <div class="col-lg-8">
        <!-- Card 1: General Information -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title text-dark mb-0">
                    <i class="bi bi-info-circle text-primary"></i> General Information
                </h5>
            </div>
            <div class="card-body">
                <!-- Title & Slug -->
                <div class="mb-3">
                    {{ Form::label('title', 'Product Title', ['class' => 'form-label']) }}
                    {{ Form::text('title', null, ['class' => 'form-control form-control-lg title' . ($errors->has('title') ? ' is-invalid' : ''), 'placeholder' => 'Enter Product Title', 'data-target' => '#slug', 'required' => 'required']) }}
                    @error('title')
                        <div class="invalid-feedback fw-semibold d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    {{ Form::label('slug', 'URL Slug', ['class' => 'form-label']) }}
                    <div class="input-group has-validation">
                        <span class="input-group-text bg-light text-muted small"><i class="bi bi-link-45deg"></i></span>
                        {{ Form::text('slug', null, ['class' => 'form-control' . ($errors->has('slug') ? ' is-invalid' : ''), 'id' => 'slug', 'placeholder' => 'auto-generated-slug']) }}
                        @error('slug')
                            <div class="invalid-feedback fw-semibold d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Category, Wood & Finish Dropdowns -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        {{ Form::label('category_id', 'Category', ['class' => 'form-label']) }}
                        {{ Form::select('category_id', $categories, null, ['class' => 'form-select', 'id' => 'category_id', 'placeholder' => '-- Select Category --']) }}
                    </div>
                    <div class="col-md-4">
                        {{ Form::label('wood_id', 'Wood Species', ['class' => 'form-label']) }}
                        {{ Form::select('wood_id', $woods, null, ['class' => 'form-select', 'id' => 'wood_id', 'placeholder' => '-- Select Wood --']) }}
                    </div>
                    <div class="col-md-4">
                        {{ Form::label('finish_id', 'Finish & Polish', ['class' => 'form-label']) }}
                        {{ Form::select('finish_id', $finishes, null, ['class' => 'form-select', 'id' => 'finish_id', 'placeholder' => '-- Select Finish --']) }}
                    </div>
                </div>

                <!-- Specifications: Code, CBM, Quantity, Price, Material -->
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        {{ Form::label('code', 'Product Code / SKU', ['class' => 'form-label']) }}
                        {{ Form::text('code', null, ['class' => 'form-control', 'placeholder' => 'e.g. BAC-001', 'required' => 'required']) }}
                    </div>
                    <div class="col-md-3">
                        {{ Form::label('price', 'Price (USD / INR)', ['class' => 'form-label']) }}
                        {{ Form::number('price', null, ['class' => 'form-control', 'step' => '0.01', 'placeholder' => '499.00']) }}
                    </div>
                    <div class="col-md-3">
                        {{ Form::label('material', 'Primary Material', ['class' => 'form-label']) }}
                        {{ Form::text('material', null, ['class' => 'form-control', 'placeholder' => 'e.g. Solid White Oak']) }}
                    </div>
                    <div class="col-md-3">
                        {{ Form::label('cbm', 'CBM Volume', ['class' => 'form-label']) }}
                        {{ Form::text('cbm', null, ['class' => 'form-control', 'placeholder' => 'e.g. 0.45']) }}
                    </div>
                </div>

                <!-- Product Dimensions (Length, Breadth & Height in cm & in) -->
                <div class="mb-3 p-3 bg-light rounded-3 border">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label class="form-label fw-bold mb-0 text-dark">
                            <i class="bi bi-rulers text-primary me-1"></i> Dimensions (Length, Breadth &amp; Height)
                        </label>
                        <span class="badge bg-white text-secondary border small" style="font-size: 0.72rem;">
                            Auto-calculates cm &harr; inches &amp; CBM
                        </span>
                    </div>

                    <!-- Metric row (cm) -->
                    <div class="row g-2 mb-2 align-items-center">
                        <div class="col-sm-3 col-md-2">
                            <span class="badge bg-primary text-white w-100 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.05em;">Metric (cm)</span>
                        </div>
                        <div class="col-4 col-sm-3 col-md-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-muted fw-semibold">L (cm)</span>
                                {{ Form::number('length_cm', null, ['class' => 'form-control', 'id' => 'length_cm', 'step' => '0.01', 'placeholder' => 'Length']) }}
                            </div>
                        </div>
                        <div class="col-4 col-sm-3 col-md-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-muted fw-semibold">B (cm)</span>
                                {{ Form::number('breadth_cm', null, ['class' => 'form-control', 'id' => 'breadth_cm', 'step' => '0.01', 'placeholder' => 'Breadth']) }}
                            </div>
                        </div>
                        <div class="col-4 col-sm-3 col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-muted fw-semibold">H (cm)</span>
                                {{ Form::number('height_cm', null, ['class' => 'form-control', 'id' => 'height_cm', 'step' => '0.01', 'placeholder' => 'Height']) }}
                            </div>
                        </div>
                    </div>

                    <!-- Imperial row (in) -->
                    <div class="row g-2 mb-2 align-items-center">
                        <div class="col-sm-3 col-md-2">
                            <span class="badge bg-secondary text-white w-100 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.05em;">Imperial (in)</span>
                        </div>
                        <div class="col-4 col-sm-3 col-md-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-muted fw-semibold">L (in)</span>
                                {{ Form::number('length_in', null, ['class' => 'form-control', 'id' => 'length_in', 'step' => '0.01', 'placeholder' => 'Length']) }}
                            </div>
                        </div>
                        <div class="col-4 col-sm-3 col-md-3">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-muted fw-semibold">B (in)</span>
                                {{ Form::number('breadth_in', null, ['class' => 'form-control', 'id' => 'breadth_in', 'step' => '0.01', 'placeholder' => 'Breadth']) }}
                            </div>
                        </div>
                        <div class="col-4 col-sm-3 col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white text-muted fw-semibold">H (in)</span>
                                {{ Form::number('height_in', null, ['class' => 'form-control', 'id' => 'height_in', 'step' => '0.01', 'placeholder' => 'Height']) }}
                            </div>
                        </div>
                    </div>

                    <!-- Dimension Summary String -->
                    <div class="mt-2">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white text-muted small fw-semibold">Summary</span>
                            {{ Form::text('dimension', null, ['class' => 'form-control', 'id' => 'dimension_summary', 'placeholder' => 'e.g. 180 × 90 × 76 cm (70.9 × 35.4 × 29.9 in)']) }}
                        </div>
                        <div class="form-text text-muted" style="font-size: 0.72rem;">
                            Auto-formatted for catalog &amp; export quotations. You may also edit this manually if needed.
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        {{ Form::label('quantity', 'Stock Quantity', ['class' => 'form-label']) }}
                        {{ Form::number('quantity', null, ['class' => 'form-control', 'placeholder' => '1']) }}
                    </div>
                    <div class="col-md-8">
                        {{ Form::label('excerpt', 'Short Summary', ['class' => 'form-label']) }}
                        {{ Form::text('excerpt', null, ['class' => 'form-control', 'placeholder' => 'Brief highlight for cards and catalog']) }}
                    </div>
                </div>

                <!-- Featured Product Toggle -->
                <div class="mb-2 p-3 bg-light rounded-3 border">
                    <label class="form-label d-block fw-bold mb-2">Featured on Homepage?</label>
                    <div class="d-flex align-items-center gap-4">
                        <div class="form-check">
                            {{ Form::radio('featured_product', 'Y', true, ['id' => 'inlineRadio1', 'class' => 'form-check-input']) }}
                            {{ Form::label('inlineRadio1', 'Yes, feature this product', ['class' => 'form-check-label fw-semibold text-success']) }}
                        </div>
                        <div class="form-check">
                            {{ Form::radio('featured_product', 'N', false, ['id' => 'inlineRadio2', 'class' => 'form-check-input']) }}
                            {{ Form::label('inlineRadio2', 'No, standard product', ['class' => 'form-check-label fw-semibold text-muted']) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Detailed Description -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title text-dark mb-0">
                    <i class="bi bi-text-paragraph text-primary"></i> Description & Overview
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-0">
                    {{ Form::textarea('description', null, ['class' => 'form-control myEditor', 'rows' => 10, 'placeholder' => 'Write detailed product description...']) }}
                </div>
            </div>
        </div>

        <!-- Card 3: Search Engine Optimization (SEO) -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title text-dark mb-0">
                    <i class="bi bi-search text-primary"></i> Search Engine Optimization (SEO)
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    {{ Form::label('meta_title', 'Meta Title', ['class' => 'form-label']) }}
                    {{ Form::text('meta_title', null, ['class' => 'form-control', 'placeholder' => 'Enter SEO Meta Title']) }}
                </div>
                <div class="mb-3">
                    {{ Form::label('meta_keywords', 'Meta Keywords', ['class' => 'form-label']) }}
                    {{ Form::text('meta_keywords', null, ['class' => 'form-control', 'placeholder' => 'wooden furniture, handcrafted table, etc.']) }}
                </div>
                <div class="mb-0">
                    {{ Form::label('meta_description', 'Meta Description', ['class' => 'form-label']) }}
                    {{ Form::textarea('meta_description', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Enter brief meta summary for search engines']) }}
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Media, Cropper & Publishing -->
    <div class="col-lg-4">
        <!-- Card 4: Product Image with Dropzone & Cropper -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="card-title text-dark mb-0">
                    <i class="bi bi-image text-primary"></i> Main Product Image
                </h5>
            </div>
            <div class="card-body">
                @include('admin.components.image-dropzone', [
                    'name' => 'image',
                    'label' => 'Main Product Image',
                    'current' => !empty($product->image) ? asset('images/products/' . $product->image) : null,
                    'aspectRatio' => '1/1',
                    'help' => 'Square ratio (1:1) recommended. Primary image shown on cards and thumbnails.'
                ])
            </div>
        </div>

        <!-- Card 4.5: Multiple Product Gallery Images -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="card-title text-dark mb-0">
                            <i class="bi bi-images text-primary me-2"></i> Additional Gallery Images
                        </h5>
                    </div>
                    <span class="badge bg-light text-primary border" style="font-size: 0.7rem;">
                        <i class="bi bi-crop me-1"></i> Drag & Drop + Crop / WebP
                    </span>
                </div>
            </div>
            <div class="card-body">
                <!-- Gallery Drag & Drop Area (HTML label natively triggers file input on click) -->
                <label for="galleryFileInput" class="gallery-dropzone-container d-block" id="galleryDropzoneContainer">
                    <div class="dropzone-icon-box">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>
                    <div class="dropzone-title">
                        Drag & drop gallery images here, or <span>browse files</span>
                    </div>
                    <p class="dropzone-desc mt-1">Select multiple images (JPG, PNG, WebP). Drag & drop to queue, then crop or adjust each image.</p>
                </label>
                <!-- Native input placed outside label to prevent any event recursion -->
                <input type="file" id="galleryFileInput" class="d-none" multiple accept="image/*">
                <!-- Synchronized multipart file input submitted with the form -->
                <input type="file" name="gallery_images[]" id="galleryFilesSync" class="d-none" multiple>

                <!-- Newly Staged / Queued Images Grid -->
                <div id="galleryStagedSection" class="d-none mt-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label class="form-label fw-bold small text-uppercase text-muted mb-0">
                            <i class="bi bi-card-image me-1"></i> Queued Gallery Photos (<span id="stagedCount">0</span>)
                        </label>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearAllStaged">
                            <i class="bi bi-trash3 me-1"></i> Clear All
                        </button>
                    </div>
                    <div class="row g-2" id="galleryStagedGrid"></div>
                </div>

                @if(!empty($product) && $product->images->isNotEmpty())
                    <div class="border-top pt-3 mt-3">
                        <label class="form-label fw-semibold mb-2">
                            <i class="bi bi-collection-play me-1 text-primary"></i> Existing Gallery Photos ({{ $product->images->count() }})
                        </label>
                        <div class="row g-2 mb-2" id="product-gallery-preview-grid">
                            @foreach($product->images as $galImg)
                                <div class="col-4 position-relative gallery-item-wrap" id="gallery-item-{{ $galImg->id }}">
                                    <div class="border rounded p-1 bg-light text-center position-relative">
                                        <img src="{{ $galImg->image_url }}" alt="Gallery Image" class="img-fluid rounded" style="height: 75px; object-fit: cover; width: 100%;">
                                        <button type="button" class="btn btn-sm btn-danger py-0 px-1 position-absolute top-0 end-0 m-1 rounded-circle"
                                                onclick="deleteGalleryImage({{ $galImg->id }})" title="Delete image" style="font-size: 0.75rem; line-height: 1;">
                                            <i class="bi bi-x"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <script>
                        function deleteGalleryImage(id) {
                            if (!confirm('Are you sure you want to remove this gallery image?')) return;
                            fetch('{{ url("admin/product/gallery-image") }}/' + id, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            }).then(res => res.json()).then(data => {
                                if (data.success) {
                                    const el = document.getElementById('gallery-item-' + id);
                                    if (el) el.remove();
                                }
                            }).catch(err => {
                                console.error(err);
                                alert('Error deleting image.');
                            });
                        }
                    </script>
                @endif
            </div>
        </div>

        <!-- Card 5: Actions & Publishing -->
        <div class="card mb-4 shadow-sm border-primary-subtle">
            <div class="card-header bg-white py-3">
                <h5 class="card-title text-dark mb-0">
                    <i class="bi bi-send-check text-success"></i> Publishing
                </h5>
            </div>
            <div class="card-body">
                @if(!empty($product->id))
                    <div class="small text-muted mb-3 d-flex flex-column gap-1">
                        <div><strong>Created:</strong> {{ $product->created_at ? $product->created_at->format('M d, Y h:i A') : 'N/A' }}</div>
                        <div><strong>Last Updated:</strong> {{ $product->updated_at ? $product->updated_at->format('M d, Y h:i A') : 'N/A' }}</div>
                    </div>
                @endif

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        {{ !empty($product->id) ? 'Update Product' : 'Save Product' }}
                    </button>
                    <a href="{{ route('admin.product.index') }}" class="btn btn-light border">
                        <i class="bi bi-x-circle me-1"></i> Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dimension Auto-Conversion & CBM Calculator Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lCm = document.getElementById('length_cm');
    const bCm = document.getElementById('breadth_cm');
    const hCm = document.getElementById('height_cm');
    const lIn = document.getElementById('length_in');
    const bIn = document.getElementById('breadth_in');
    const hIn = document.getElementById('height_in');
    const cbmInput = document.querySelector('input[name="cbm"]');
    const dimSummary = document.getElementById('dimension_summary');

    function syncDimensions(sourceUnit) {
        if (sourceUnit === 'cm') {
            if (lCm && lCm.value !== '') lIn.value = (parseFloat(lCm.value) / 2.54).toFixed(1);
            if (bCm && bCm.value !== '') bIn.value = (parseFloat(bCm.value) / 2.54).toFixed(1);
            if (hCm && hCm.value !== '') hIn.value = (parseFloat(hCm.value) / 2.54).toFixed(1);
        } else if (sourceUnit === 'in') {
            if (lIn && lIn.value !== '') lCm.value = (parseFloat(lIn.value) * 2.54).toFixed(1);
            if (bIn && bIn.value !== '') bCm.value = (parseFloat(bIn.value) * 2.54).toFixed(1);
            if (hIn && hIn.value !== '') hCm.value = (parseFloat(hIn.value) * 2.54).toFixed(1);
        }

        // Auto calculate CBM: (L * B * H in cm) / 1,000,000
        if (lCm && bCm && hCm && lCm.value && bCm.value && hCm.value) {
            const l = parseFloat(lCm.value);
            const b = parseFloat(bCm.value);
            const h = parseFloat(hCm.value);
            if (l > 0 && b > 0 && h > 0) {
                const cbm = (l * b * h) / 1000000;
                if (cbmInput && (!cbmInput.value || cbmInput.dataset.autoCalculated === 'true')) {
                    cbmInput.value = cbm.toFixed(3);
                    cbmInput.dataset.autoCalculated = 'true';
                }
            }
        }

        // Auto format dimension summary string
        if (dimSummary && (!dimSummary.value || dimSummary.dataset.autoGenerated === 'true')) {
            const parts = [];
            if (lCm && bCm && hCm && lCm.value && bCm.value && hCm.value) {
                parts.push(`${lCm.value} × ${bCm.value} × ${hCm.value} cm`);
            }
            if (lIn && bIn && hIn && lIn.value && bIn.value && hIn.value) {
                parts.push(`(${lIn.value} × ${bIn.value} × ${hIn.value} in)`);
            }
            if (parts.length > 0) {
                dimSummary.value = parts.join(' ');
                dimSummary.dataset.autoGenerated = 'true';
            }
        }
    }

    [lCm, bCm, hCm].forEach(function (el) {
        if (el) el.addEventListener('input', function () { syncDimensions('cm'); });
    });
    [lIn, bIn, hIn].forEach(function (el) {
        if (el) el.addEventListener('input', function () { syncDimensions('in'); });
    });

    if (cbmInput) {
        cbmInput.addEventListener('input', function () {
            this.dataset.autoCalculated = 'false';
        });
    }
    if (dimSummary) {
        dimSummary.addEventListener('input', function () {
            this.dataset.autoGenerated = 'false';
        });
    }
});
</script>
