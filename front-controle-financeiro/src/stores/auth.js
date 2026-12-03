import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import api from '../services/api'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('token'))
  const usuario = ref(JSON.parse(localStorage.getItem('user') || 'null'))

  const logado = computed(() => !!token.value)

  function guardarSessao(dados) {
    token.value = dados.token
    usuario.value = dados.user
    localStorage.setItem('token', dados.token)
    localStorage.setItem('user', JSON.stringify(dados.user))
  }

  function limparSessao() {
    token.value = null
    usuario.value = null
    localStorage.removeItem('token')
    localStorage.removeItem('user')
  }

  async function entrar(credenciais) {
    const { data } = await api.post('/login', credenciais)
    guardarSessao(data)
    return data.message
  }

  async function cadastrar(dadosCadastro) {
    const { data } = await api.post('/register', dadosCadastro)
    guardarSessao(data)
    return data.message
  }

  async function sair() {
    try {
      await api.post('/logout')
    } finally {
      limparSessao()
    }
  }

  return { token, usuario, logado, entrar, cadastrar, sair }
})
