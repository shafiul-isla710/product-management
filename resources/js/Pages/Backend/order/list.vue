<script setup>
import Admin from '@/Layouts/admin.vue';
import { Link } from '@inertiajs/vue3';

</script>


<template>
<Admin>
  <!-- Recent Orders Table -->
      <div class="card mt-4">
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
      </div>
</Admin>

</template>

<style scoped>

</style>