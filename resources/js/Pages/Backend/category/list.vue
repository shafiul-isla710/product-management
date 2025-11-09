<script setup>
import Admin from '@/Layouts/admin.vue';
import { Link } from '@inertiajs/vue3';

</script>


<template>
<Admin>
    <!-- Product Table -->
<div class="card mt-4">
  <div class="card-header bg-white d-flex justify-content-between align-items-center">
    <span class="fw-bold">Products</span>
    <Link class="btn btn-primary" href="/admin/category-create" >Add New category</Link>
    
  </div>
  <div class="card-body">
    <table class="table table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Product Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Wireless Earbuds</td>
          <td>Electronics</td>
          <td>$49</td>
          <td>120 pcs</td>
          <td><span class="badge bg-success">Active</span></td>
          <td>
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr>
          <td>2</td>
          <td>Smart Watch</td>
          <td>Gadgets</td>
          <td>$99</td>
          <td>80 pcs</td>
          <td><span class="badge bg-warning text-dark">Low Stock</span></td>
          <td>
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
        <tr>
          <td>3</td>
          <td>Bluetooth Speaker</td>
          <td>Audio</td>
          <td>$59</td>
          <td>200 pcs</td>
          <td><span class="badge bg-success">Active</span></td>
          <td>
            <button class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></button>
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>


</Admin>

</template>

<style scoped>

</style>