import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const routes = [
  { path: '/', redirect: '/lancamentos' },
  {
    path: '/login',
    name: 'login',
    component: () => import('../views/LoginView.vue'),
    meta: { visitante: true, titulo: 'Entrar' },
  },
  {
    path: '/cadastro',
    name: 'cadastro',
    component: () => import('../views/CadastroView.vue'),
    meta: { visitante: true, titulo: 'Criar conta' },
  },
  {
    path: '/lancamentos',
    name: 'lancamentos',
    component: () => import('../views/LancamentosView.vue'),
    meta: { auth: true, titulo: 'Lançamentos' },
  },
  {
    path: '/lancamentos/novo',
    name: 'lancamento-novo',
    component: () => import('../views/LancamentoFormView.vue'),
    meta: { auth: true, titulo: 'Novo lançamento' },
  },
  {
    path: '/lancamentos/:id/editar',
    name: 'lancamento-editar',
    component: () => import('../views/LancamentoFormView.vue'),
    meta: { auth: true, titulo: 'Editar lançamento' },
  },
  {
    path: '/categorias',
    name: 'categorias',
    component: () => import('../views/CategoriasView.vue'),
    meta: { auth: true, titulo: 'Categorias' },
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'nao-encontrada',
    component: () => import('../views/NaoEncontradaView.vue'),
    meta: { titulo: 'Página não encontrada' },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach((to) => {
  const auth = useAuthStore()
  if (to.meta.auth && !auth.logado) return { name: 'login', query: { redirect: to.fullPath } }
  if (to.meta.visitante && auth.logado) return { name: 'lancamentos' }
})

router.afterEach((to) => {
  document.title = `${to.meta.titulo || 'Agenda'} · Meu Bolso`
})

export default router
