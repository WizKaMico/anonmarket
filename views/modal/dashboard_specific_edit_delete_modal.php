<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel"  style="color:black;">Edit Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="edit-id" style="color:black;">
          <div class="mb-3">
            <label for="edit-name" class="form-label" style="color:black;">Product Name</label>
            <input type="text" class="form-control" id="edit-name" name="name" required>
          </div>
          <div class="mb-3">
            <label for="edit-price" class="form-label" style="color:black;">Price</label>
            <input type="number" class="form-control" id="edit-price" name="price" required>
          </div>
          <div class="mb-3">
            <label for="edit-quantity" class="form-label" style="color:black;">Quantity</label>
            <input type="number" class="form-control" id="edit-quantity" name="quantity" required>
          </div>
          <div class="mb-3">
            <label for="edit-category" class="form-label" style="color:black;">Category</label>
            <input type="text" class="form-control" id="edit-category" name="category" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" id="addProduct" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" id="addProduct" name="editProduct" class="btn btn-primary">Update Product</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Edit / Add Image Modal -->
<div class="modal fade" id="editAddImageModal" tabindex="-1" aria-labelledby="editAddImageModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="editAddImageModalLabel"  style="color:black;">Edit Product Image</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" name="id" id="image-id">
          <div class="mb-3">
            
            <label for="edit-name" class="form-label" style="color:black;">Product Image</label>
            <input type="file" class="form-control" name="image" id="edit-image" required>

          </div>
        </div>
        <div class="modal-footer">
          <button type="button" id="addProduct" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" id="addProduct" name="addUpdateProductImage" class="btn btn-primary">Update Product</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="deleteModalLabel" style="color:black;">Delete Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="delete-id">
          <p  style="color:black;">Are you sure you want to delete this product?</p>
        </div>
        <div class="modal-footer">
          <button type="button" id="addProduct" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" id="addProduct" name="deleteProduct" class="btn btn-danger">Delete</button>
        </div>
      </div>
    </form>
  </div>
</div>
