<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useNotificacaoStore } from '../stores/notificacao'
import { errosDeCampos, mensagemDeErro } from '../services/api'

const auth = useAuthStore()
const notificacao = useNotificacaoStore()
const router = useRouter()
const route = useRoute()

const form = reactive({ email: '', password: '' })
const erros = ref({})
const enviando = ref(false)

async function enviar() {
  erros.value = {}
  enviando.value = true
  try {
    const mensagem = await auth.entrar(form)
    notificacao.sucesso(mensagem)
    router.push(route.query.redirect || { name: "lancamentos" })
  } catch (e) {
    erros.value = errosDeCampos(e)
    if (!Object.keys(erros.value).length) notificacao.erro(mensagemDeErro(e))
  } finally {
    enviando.value = false
  }
}
</script>

<template>
  <section class="cartao cartao-estreito">
    <h1>Entrar</h1>
    <p class="apoio">Acesse sua conta para acompanhar suas receitas e despesas.</p>

    <form novalidate @submit.prevent="enviar">
      <div class="campo">
        <label for="email">E-mail</label>
        <input id="email" v-model="form.email" type="email" autocomplete="email" :class="{ invalido: erros.email }" />
        <small v-if="erros.email" class="erro-campo">{{ erros.email }}</small>
      </div>

      <div class="campo">
        <label for="senha">Senha</label>
        <input id="senha" v-model="form.password" type="password" autocomplete="current-password" :class="{ invalido: erros.password }" />
        <small v-if="erros.password" class="erro-campo">{{ erros.password }}</small>
      </div>

      <button class="btn btn-primario btn-cheio" :disabled="enviando">
        {{ enviando ? 'Entrando...' : 'Entrar' }}
      </button>
    </form>

    <p class="rodape-form">Ainda não tem conta? <RouterLink to="/cadastro">Criar conta</RouterLink></p>
  </section>
</template>
