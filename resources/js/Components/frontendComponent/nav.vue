<script setup>
import { Link } from '@inertiajs/vue3';

</script>


<template>

<nav class="navbar navbar-light bg-light shadow-sm">
  <div class="container d-flex justify-content-between align-items-center">
    
    <!-- Logo -->
    <a class="navbar-brand fw-bold text-primary" href="#">ShopEase</a>
    
    <!-- Menu Links -->
    <div class="d-flex gap-3">
      <Link href="/" class="nav-link text-dark">Home</Link>
      <Link href="/product" class="nav-link text-dark">Product</Link>
      <a href="#" class="nav-link text-dark">Categories</a>
      <a href="#" class="nav-link text-dark">Contact</a>
    </div>

    <!-- Search & Cart -->
    <div class="d-flex gap-2 align-items-center">
      <input type="text" class="form-control form-control-sm" placeholder="Search products">
      <button class="btn btn-outline-primary btn-sm">Search</button>
      <a href="#" class="btn btn-outline-secondary btn-sm position-relative">
        <i class="bi bi-cart"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
          3
        </span>
      </a>
    </div>

  </div>
</nav>

</template>

<style scoped>


</style>