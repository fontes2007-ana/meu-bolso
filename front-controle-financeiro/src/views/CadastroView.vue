<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useNotificacaoStore } from '../stores/notificacao'
import { errosDeCampos, mensagemDeErro } from '../services/api'

const auth = useAuthStore()
const notificacao = useNotificacaoStore()
const router = useRouter()

const form = reactive({ name: '', email: '', password: '', password_confirmation: '' })
const erros = ref({})
const enviando = ref(false)

async function enviar() {
  erros.value = {}
  enviando.value = true
  try {
    const mensagem = await auth.cadastrar(form)
    notificacao.sucesso(mensagem)
    router.push({ name: 'lancamentos' })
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
    <h1>Criar conta</h1>
    <p class="apoio">Leva menos de um minuto. Depois é só registrar seus lançamentos.</p>

    <form novalidate @submit.prevent="enviar">
      <div class="campo">
        <label for="nome">Nome</label>
        <input id="nome" v-model="form.name" autocomplete="name" :class="{ invalido: erros.name }" />
        <small v-if="erros.name" class="erro-campo">{{ erros.name }}</small>
      </div>

      <div class="campo">
        <label for="email">E-mail</label>
        <input id="email" v-model="form.email" type="email" autocomplete="email" :class="{ invalido: erros.email }" />
        <small v-if="erros.email" class="erro-campo">{{ erros.email }}</small>
      </div>

      <div class="campo">
        <label for="senha">Senha</label>
        <input id="senha" v-model="form.password" type="password" autocomplete="new-password" :class="{ invalido: erros.password }" />
        <small v-if="erros.password" class="erro-campo">{{ erros.password }}</small>
      </div>

      <div class="campo">
        <label for="confirmacao">Confirmar senha</label>
        <input id="confirmacao" v-model="form.password_confirmation" type="password" autocomplete="new-password" />
      </div>

      <button class="btn btn-primario btn-cheio" :disabled="enviando">
        {{ enviando ? 'Criando conta...' : 'Criar conta' }}
      </button>
    </form>

    <p class="rodape-form">Já tem conta? <RouterLink to="/login">Entrar</RouterLink></p>
  </section>
</template>
