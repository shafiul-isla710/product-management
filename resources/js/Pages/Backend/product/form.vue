<script setup>
import Admin from '@/Layouts/admin.vue';

</script>


<template>
<Admin>
    <!-- Product Table -->
<div class="card mt-4">
  <div class="card-header bg-white fw-bold">
    Add New Product
  </div>
  <div class="card-body">
    <form>
      <div class="row mb-3">
        <div class="col-md-6">
          <label for="name" class="form-label">Product Name</label>
          <input type="text" class="form-control" id="name" placeholder="Enter product name">
        </div>
        <div class="col-md-6">
          <label for="category" class="form-label">Category</label>
          <select id="category" class="form-select">
            <option selected disabled>Select category</option>
            <option>Electronics</option>
            <option>Fashion</option>
            <option>Accessories</option>
            <option>Home & Living</option>
          </select>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label for="price" class="form-label">Price ($)</label>
          <input type="number" class="form-control" id="price" placeholder="Enter price">
        </div>
        <div class="col-md-6">
          <label for="stock" class="form-label">Stock Quantity</label>
          <input type="number" class="form-control" id="stock" placeholder="Enter available stock">
        </div>
      </div>

      <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" class="form-control" rows="3" placeholder="Enter product description"></textarea>
      </div>

      <div class="mb-3">
        <label for="image" class="form-label">Product Image</label>
        <input type="file" class="form-control" id="image">
      </div>

      <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-secondary me-2">Cancel</button>
        <button type="submit" class="btn btn-primary">Save Product</button>
      </div>
    </form>
  </div>
</div>



</Admin>

</template>

<style scoped>

</style>