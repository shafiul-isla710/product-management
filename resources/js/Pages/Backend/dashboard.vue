<script setup>
import Admin from '@/Layouts/admin.vue';




</script>


<template>
    <Admin>
         <!-- Dashboard Cards -->
      <div class="row g-3">
        <div class="col-md-3 col-sm-6">
          <div class="card text-center">
            <div class="card-body">
              <i class="bi bi-bag fs-1 text-primary"></i>
              <h6 class="mt-2">Total Orders</h6>
              <p class="fw-bold fs-5 mb-0">1,245</p>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="card text-center">
            <div class="card-body">
              <i class="bi bi-currency-dollar fs-1 text-success"></i>
              <h6 class="mt-2">Revenue</h6>
              <p class="fw-bold fs-5 mb-0">$58,700</p>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="card text-center">
            <div class="card-body">
              <i class="bi bi-people fs-1 text-warning"></i>
              <h6 class="mt-2">Customers</h6>
              <p class="fw-bold fs-5 mb-0">2,150</p>
            </div>
          </div>
        </div>

        <div class="col-md-3 col-sm-6">
          <div class="card text-center">
            <div class="card-body">
              <i class="bi bi-box-seam fs-1 text-danger"></i>
              <h6 class="mt-2">Products</h6>
              <p class="fw-bold fs-5 mb-0">320</p>
            </div>
          </div>
        </div>
      </div>
    </Admin>

</template>

<style scoped>

</style>