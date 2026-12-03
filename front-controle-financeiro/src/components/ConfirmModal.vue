<script setup>
defineProps({
  aberto: Boolean,
  titulo: { type: String, default: 'Confirmar ação' },
  mensagem: String,
  textoConfirmar: { type: String, default: 'Excluir' },
  carregando: Boolean,
})
defineEmits(['confirmar', 'cancelar'])
</script>

<template>
  <div v-if="aberto" class="modal-fundo" @click.self="$emit('cancelar')" @keydown.esc="$emit('cancelar')">
    <div class="modal" role="dialog" aria-modal="true" :aria-label="titulo">
      <h2>{{ titulo }}</h2>
      <p>{{ mensagem }}</p>
      <div class="modal-acoes">
        <button class="btn btn-contorno" :disabled="carregando" @click="$emit('cancelar')">Cancelar</button>
        <button class="btn btn-perigo" :disabled="carregando" @click="$emit('confirmar')">
          {{ carregando ? 'Aguarde...' : textoConfirmar }}
        </button>
      </div>
    </div>
  </div>
</template>
