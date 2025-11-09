import { createMemoryHistory, createRouter } from 'vue-router'

import ProductCreate from '@/Pages/Backend/product/form.vue'

const routes = [
  { path: '/product-create',name: 'product-create', component: ProductCreate },
]

const router = createRouter({
  history: createMemoryHistory(),
  routes,
})

export default router