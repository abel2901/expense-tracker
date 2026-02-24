import { createRouter, createWebHistory } from 'vue-router'
import ListarGastos from '../views/ListarGastos.vue'
import ExpenseForm from '../views/ExpenseForm.vue'
import Dashboard from '@/views/Dashboard.vue'
import ResumoBalanco from '@/components/ResumoBalanco.vue'

const routes = [
  {
    path: '/ListarGastos',
    name: 'ListarGastos',
    component: ListarGastos
  },
  {
    path: '/ExpenseForm',
    name: 'ExpenseForm',
    component: ExpenseForm
  },
  {
    path: '/Dashboard',
    name: 'Dashboard',
    component: Dashboard
  }, 
  {
    path: '/ResumoBalanco',
    name: 'ResumoBalanco',
    component: ResumoBalanco
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

export default router