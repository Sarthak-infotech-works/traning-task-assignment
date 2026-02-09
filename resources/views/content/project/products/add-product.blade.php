@section('vendor-style')
@vite([
'resources/assets/vendor/libs/quill/typography.scss',
'resources/assets/vendor/libs/quill/katex.scss',
'resources/assets/vendor/libs/quill/editor.scss',
'resources/assets/vendor/libs/select2/select2.scss',
'resources/assets/vendor/libs/dropzone/dropzone.scss',
'resources/assets/vendor/libs/flatpickr/flatpickr.scss',
'resources/assets/vendor/libs/tagify/tagify.scss',

'resources/assets/css/products.css',

])
@endsection

@section('vendor-script')
@vite([
'resources/assets/vendor/libs/quill/katex.js',
'resources/assets/vendor/libs/quill/quill.js',
'resources/assets/vendor/libs/select2/select2.js',
'resources/assets/vendor/libs/dropzone/dropzone.js',
'resources/assets/vendor/libs/jquery-repeater/jquery-repeater.js',
'resources/assets/vendor/libs/flatpickr/flatpickr.js',
'resources/assets/vendor/libs/tagify/tagify.js'
])
@endsection

<!-- Large Modal -->
<div class="modal fade" id="largeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title">Add New Product</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <form id="addProductForm">

          <div class="app-ecommerce">
            <div class="row">

              <!-- Left Column -->
              <div class="col-12 col-lg-8">

                <!-- Product Information -->
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title mb-0">Product Information</h5>
                  </div>
                  <div class="card-body">

                    <div class="mb-4">
                      <label class="form-label">Name</label>
                      <input type="text" class="form-control" placeholder="Product title" name="name">
                    </div>

                    <div class="row mb-4">
                      <div class="col">
                        <label class="form-label">SKU</label>
                        <input type="number" class="form-control" placeholder="SKU" name="sku">
                      </div>
                      <div class="col">
                        <label class="form-label">Barcode</label>
                        <input type="text" class="form-control" placeholder="0123-4567" name="barcode">
                      </div>
                    </div>

                    <!-- Description -->
                    <div>
                      <label class="mb-1">Description (Optional)</label>
                      <textarea
                        name="description"
                        rows="6"
                        class="form-control"
                        placeholder="Write product description..."
                        style="resize: vertical;"></textarea>
                    </div>
                  </div>
                </div>

                <!-- Media -->
                <div class="card mb-4">
                  <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title mb-0">Product Image</h5>
                    <a href="javascript:void(0);" class="fw-medium">Add media from URL</a>
                  </div>
                  <div class="card-body p-4   ">
                    <div id="productImageDropzone" class="dropzone needsclick p-2 ">
                      <div class="dz-message needsclick text-center">
                        <p class="h4 pt-3 mb-2">Drag & drop image</p>
                        <p class="text-muted">or</p>
                        <!-- <span class="btn btn-sm btn-label-primary">Browse</span> -->
                        <button
                          type="button"
                          class="btn btn-sm btn-label-primary dz-clickable mb-2">
                          Browse
                        </button>

                      </div>
                    </div>
                  </div>
                </div>

              </div>

              <!-- Right Column -->
              <div class="col-12 col-lg-4">

                <!-- Pricing -->
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title mb-0">Pricing</h5>
                  </div>
                  <div class="card-body">
                    <div class="mb-4">
                      <label class="form-label">Base Price</label>
                      <input type="number" class="form-control" placeholder="Price" name="base_price">
                    </div>
                    <div>
                      <label class="form-label">Discounted Price</label>
                      <input type="number" class="form-control" placeholder="Discounted Price" name="discounted_price">
                    </div>
                    <div>
                      <label class="form-label">Quantity</label>
                      <input type="number" class="form-control" placeholder="Quantity" name="qty">
                    </div>
                  </div>
                </div>

                <!-- Organize -->
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title mb-0">Organize</h5>
                  </div>
                  <div class="card-body">

                    <div class="mb-4">
                      <label class="form-label">Category</label>
                      <select class="form-select" name="category">
                        <option value="">Select Category</option>
                        <option>Men's Clothing</option>
                        <option>Women's Clothing</option>
                        <option>Kid's Clothing</option>
                      </select>
                    </div>

                    <div>
                      <label class="form-label">Status</label>
                      <select class="form-select" name="status">
                        <option>Published</option>
                        <!-- <option>Scheduled</option> -->
                        <option>Inactive</option>
                      </select>
                    </div>

                  </div>
                </div>

              </div>
            </div>
          </div>

        </form>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
          Cancel
        </button>
        <button type="submit" form="addProductForm" class="btn btn-primary">
          Save Product
        </button>
      </div>

    </div>
  </div>
</div>