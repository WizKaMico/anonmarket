<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" action="">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" style="color:black;">List Product</h5></div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="name" class="form-label" style="color:black;">Product Name</label>
            <input type="text" name="name" id="name" class="form-control mb-2" placeholder="Name" required>
          </div>
          <div class="mb-3">
            <label for="price" class="form-label" style="color:black;">Product Price</label>
            <input type="number" name="price" id="price" class="form-control mb-2" placeholder="Price" required>
          </div>
          <div class="mb-3">
            <label for="quantity" class="form-label" style="color:black;">Product Quantity</label>
            <input type="number" name="quantity" id="quantity" class="form-control" placeholder="Quantity" required>
          </div>
          <div class="mb-3">
            <label for="category" class="form-label" style="color:black;">Product Category</label>
            <input type="text" name="category" id="category" class="form-control" placeholder="Category" required>
          </div>
        
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" id="addProduct" data-bs-dismiss="modal">Cancel</button>
          <input type="submit" id="addProduct" name="addProduct" class="btn btn-primary" value="Add Product">
        </div>
      </div>
    </form>
  </div>
</div>
