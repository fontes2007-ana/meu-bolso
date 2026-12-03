import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'

export const useCategoriasStore = defineStore('categorias', () => {
  const lista = ref([])
  const carregando = ref(false)

  async function carregar() {
    carregando.value = true
    try {
      const { data } = await api.get('/categorias')
      lista.value = data.data
    } finally {
      carregando.value = false
    }
  }

  async function criar(dados) {
    const { data } = await api.post('/categorias', dados)
    await carregar()
    return data.message
  }

  async function atualizar(id, dados) {
    const { data } = await api.put(`/categorias/${id}`, dados)
    await carregar()
    return data.message
  }

  async function excluir(id) {
    const { data } = await api.delete(`/categorias/${id}`)
    await carregar()
    return data.message
  }

  return { lista, carregando, carregar, criar, atualizar, excluir }
})
