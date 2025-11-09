<script setup>
import { Link } from '@inertiajs/vue3';
</script>


<template>

<div class="container-fluid">
  <div class="row">
    
    <!-- Sidebar -->
    <nav class="col-md-3 col-lg-2 d-md-block bg-white border-end vh-100 p-3">
      <h4 class="text-primary fw-bold mb-4">ShopEase</h4>
      <ul class="nav flex-column">

        <li class="nav-item mb-2">
          <Link class="nav-link active" href="/admin/dashboard"><i class="bi bi-speedometer2 me-2"></i> Dashboard</Link>
        </li>

        <li class="nav-item mb-2">
          <Link class="nav-link active" href="/admin/products"><i class="bi bi-speedometer2 me-2"></i> Product</Link>
        </li>

        <li class="nav-item mb-2">
          <Link class="nav-link active" href="/admin/categories"><i class="bi bi-speedometer2 me-2"></i> Category</Link>
        </li>

        <li class="nav-item mb-2">
          <Link class="nav-link active" href="/admin/orders"><i class="bi bi-speedometer2 me-2"></i> Orders</Link>
        </li>

        <li class="nav-item mb-2">
          <a class="nav-link" href="#"><i class="bi bi-people me-2"></i> Customers</a>
        </li>

        <li class="nav-item mb-2">
          <a class="nav-link" href="#"><i class="bi bi-gear me-2"></i> Settings</a>
        </li>
      </ul>
    </nav>

    <!-- Main Content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-4">
      
      <!-- Navbar -->
      <nav class="navbar navbar-light bg-white shadow-sm mt-3 mb-4 rounded">
        <div class="container-fluid">
          <span class="navbar-brand mb-0 fw-bold">Dashboard</span>
          <div>
            <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</button>
          </div>
        </div>
      </nav>

      <slot></slot>
     

      <!-- Recent Orders Table -->
      <!-- <div class="card mt-4">
        <div class="card-header bg-white fw-bold">Recent Orders</div>
        <div class="card-body">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Rakib Hasan</td>
                <td>Wireless Earbuds</td>
                <td>$49</td>
                <td><span class="badge bg-success">Delivered</span></td>
              </tr>
              <tr>
                <td>2</td>
                <td>Nasrin Akter</td>
                <td>Smart Watch</td>
                <td>$99</td>
                <td><span class="badge bg-warning text-dark">Pending</span></td>
              </tr>
              <tr>
                <td>3</td>
                <td>Siam Khan</td>
                <td>Gaming Mouse</td>
                <td>$39</td>
                <td><span class="badge bg-danger">Cancelled</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div> -->

    </main>
  </div>
</div>
 
</template>

<style scoped>

</style>