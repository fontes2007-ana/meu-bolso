import { defineStore } from 'pinia'
import { ref } from 'vue'
import api from '../services/api'
import { mesAtual } from '../utils/format'

export const useLancamentosStore = defineStore('lancamentos', () => {
  const lista = ref([])
  const resumo = ref({ receitas: 0, despesas: 0, saldo: 0 })
  const carregando = ref(false)
  const filtros = ref({ mes: mesAtual(), tipo: '', categoria_id: '', busca: '' })

  const semVazios = (obj) => Object.fromEntries(Object.entries(obj).filter(([, v]) => v !== ''))

  async function carregar() {
    carregando.value = true
    try {
      const [respLista, respResumo] = await Promise.all([
        api.get('/lancamentos', { params: semVazios(filtros.value) }),
        api.get('/lancamentos/resumo', { params: semVazios({ mes: filtros.value.mes }) }),
      ])
      lista.value = respLista.data.data
      resumo.value = respResumo.data.data
    } finally {
      carregando.value = false
    }
  }

  async function buscar(id) {
    const { data } = await api.get(`/lancamentos/${id}`)
    return data.data
  }

  async function criar(dados) {
    const { data } = await api.post('/lancamentos', dados)
    return data.message
  }

  async function atualizar(id, dados) {
    const { data } = await api.put(`/lancamentos/${id}`, dados)
    return data.message
  }

  async function excluir(id) {
    const { data } = await api.delete(`/lancamentos/${id}`)
    await carregar()
    return data.message
  }

  return { lista, resumo, carregando, filtros, carregar, buscar, criar, atualizar, excluir }
})
