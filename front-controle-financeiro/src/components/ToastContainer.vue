<script setup>
import { useNotificacaoStore } from '../stores/notificacao'

const notificacao = useNotificacaoStore()
</script>

<template>
  <div class="toasts" aria-live="polite">
    <TransitionGroup name="toast">
      <div v-for="item in notificacao.itens" :key="item.id" class="toast" :class="`toast-${item.tipo}`" role="status">
        <span>{{ item.texto }}</span>
        <button class="toast-fechar" aria-label="Fechar aviso" @click="notificacao.remover(item.id)">×</button>
      </div>
    </TransitionGroup>
  </div>
</template>
