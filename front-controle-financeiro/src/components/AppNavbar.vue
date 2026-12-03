<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useNotificacaoStore } from '../stores/notificacao'

const auth = useAuthStore()
const notificacao = useNotificacaoStore()
const router = useRouter()

async function sair() {
  try {
    await auth.sair()
  } catch {
    // mesmo com falha de rede a sessão local é encerrada
  }
  notificacao.sucesso('Você saiu da sua conta.')
  router.push({ name: 'login' })
}
</script>

<template>
  <header class="barra">
    <div class="barra-interna">
      <RouterLink to="/" class="marca">Meu Bolso</RouterLink>

      <nav v-if="auth.logado" class="menu" aria-label="Principal">
        <RouterLink to="/lancamentos">Lançamentos</RouterLink>
        <RouterLink to="/categorias">Categorias</RouterLink>
      </nav>

      <div class="barra-direita">
        <template v-if="auth.logado">
          <span class="nome-usuario">{{ auth.usuario?.name }}</span>
          <button class="btn btn-claro" @click="sair">Sair</button>
        </template>
        <template v-else>
          <RouterLink to="/login" class="link-barra">Entrar</RouterLink>
          <RouterLink to="/cadastro" class="btn btn-claro">Criar conta</RouterLink>
        </template>
      </div>
    </div>
  </header>
</template>
