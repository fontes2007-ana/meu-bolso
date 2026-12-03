import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useNotificacaoStore = defineStore('notificacao', () => {
  const itens = ref([])
  let proximoId = 1

  function mostrar(tipo, texto, duracao = 4500) {
    const id = proximoId++
    itens.value.push({ id, tipo, texto })
    setTimeout(() => remover(id), duracao)
  }

  const sucesso = (texto) => mostrar('sucesso', texto)
  const erro = (texto) => mostrar('erro', texto, 6000)

  function remover(id) {
    itens.value = itens.value.filter((i) => i.id !== id)
  }

  return { itens, mostrar, sucesso, erro, remover }
})
