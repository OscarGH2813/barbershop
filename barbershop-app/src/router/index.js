import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth.store'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: () => import('@/views/auth/LoginView.vue'),
      meta: { requiresGuest: true },
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('@/views/auth/RegisterView.vue'),
      meta: { requiresGuest: true },
    },
    {
      path: '/client',
      component: () => import('@/components/layout/ClientLayout.vue'),
      meta: { requiresAuth: true, role: 'client' },
      children: [
        { path: '', name: 'client-dashboard', component: () => import('@/views/client/DashboardView.vue') },
        { path: 'appointments', name: 'client-appointments', component: () => import('@/views/client/AppointmentsView.vue') },
        { path: 'book', name: 'client-book', component: () => import('@/views/client/BookingView.vue') },
        { path: 'loyalty', name: 'client-loyalty', component: () => import('@/views/client/LoyaltyView.vue') },
        { path: 'profile', name: 'client-profile', component: () => import('@/views/client/ProfileView.vue') },
      ],
    },
    {
      path: '/barber',
      component: () => import('@/components/layout/BarberLayout.vue'),
      meta: { requiresAuth: true, role: 'barber' },
      children: [
        { path: '', name: 'barber-dashboard', component: () => import('@/views/barber/DashboardView.vue') },
        { path: 'agenda', name: 'barber-agenda', component: () => import('@/views/barber/AgendaView.vue') },
        { path: 'schedules', name: 'barber-schedules', component: () => import('@/views/barber/SchedulesView.vue') },
        { path: 'blocks', name: 'barber-blocks', component: () => import('@/views/barber/BlocksView.vue') },
      ],
    },
    {
      path: '/admin',
      component: () => import('@/components/layout/AdminLayout.vue'),
      meta: { requiresAuth: true, role: 'admin' },
      children: [
        { path: '', name: 'admin-dashboard', component: () => import('@/views/admin/DashboardView.vue') },
        { path: 'users', name: 'admin-users', component: () => import('@/views/admin/UsersView.vue') },
        { path: 'barbers', name: 'admin-barbers', component: () => import('@/views/admin/BarbersView.vue') },
        { path: 'services', name: 'admin-services', component: () => import('@/views/admin/ServicesView.vue') },
        { path: 'appointments', name: 'admin-appointments', component: () => import('@/views/admin/AppointmentsView.vue') },
        { path: 'price-rules', name: 'admin-price-rules', component: () => import('@/views/admin/PriceRulesView.vue') },
        { path: 'holidays', name: 'admin-holidays', component: () => import('@/views/admin/HolidaysView.vue') },
      ],
    },
    {
      path: '/unauthorized',
      name: 'unauthorized',
      component: () => import('@/views/UnauthorizedView.vue'),
    },
    {
      path: '/:pathMatch(.*)*',
      name: 'not-found',
      component: () => import('@/views/NotFoundView.vue'),
    },
  ],
})

router.beforeEach(async function(to) {
  const auth = useAuthStore()

  if (auth.token && !auth.user) {
    await auth.fetchMe()
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  if (to.meta.requiresGuest && auth.isAuthenticated) {
    if (auth.userRole === 'admin') {
      return { name: 'admin-dashboard' }
    } else if (auth.userRole === 'barber') {
      return { name: 'barber-dashboard' }
    } else {
      return { name: 'client-dashboard' }
    }
  }

  if (to.meta.role && auth.userRole !== to.meta.role) {
    return { name: 'unauthorized' }
  }
})

export default router
