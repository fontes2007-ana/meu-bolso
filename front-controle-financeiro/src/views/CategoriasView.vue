<script setup>
import { onMounted, reactive, ref } from 'vue'
import { useCategoriasStore } from '../stores/categorias'
import { useNotificacaoStore } from '../stores/notificacao'
import { errosDeCampos, mensagemDeErro } from '../services/api'
import ConfirmModal from '../components/ConfirmModal.vue'

const categorias = useCategoriasStore()
const notificacao = useNotificacaoStore()

const form = reactive({ nome: '', cor: '#0E7C7B' })
const editandoId = ref(null)
const erros = ref({})
const enviando = ref(false)
const alvoExclusao = ref(null)
const excluindo = ref(false)

onMounted(async () => {
  try {
    await categorias.carregar()
  } catch (e) {
    notificacao.erro(mensagemDeErro(e))
  }
})

function iniciarEdicao(c) {
  editandoId.value = c.id
  form.nome = c.nome
  form.cor = c.cor
  erros.value = {}
}

function cancelarEdicao() {
  editandoId.value = null
  form.nome = ''
  form.cor = '#0E7C7B'
  erros.value = {}
}

async function enviar() {
  erros.value = {}
  enviando.value = true
  try {
    const mensagem = editandoId.value
      ? await categorias.atualizar(editandoId.value, { ...form })
      : await categorias.criar({ ...form })
    notificacao.sucesso(mensagem)
    cancelarEdicao()
  } catch (e) {
    erros.value = errosDeCampos(e)
    if (!Object.keys(erros.value).length) notificacao.erro(mensagemDeErro(e))
  } finally {
    enviando.value = false
  }
}

async function confirmarExclusao() {
  excluindo.value = true
  try {
    notificacao.sucesso(await categorias.excluir(alvoExclusao.value.id))
    if (editandoId.value === alvoExclusao.value.id) cancelarEdicao()
    alvoExclusao.value = null
  } catch (e) {
    notificacao.erro(mensagemDeErro(e))
  } finally {
    excluindo.value = false
  }
}
</script>

<template>
  <section>
    <div class="cabecalho-pagina">
      <h1>Categorias</h1>
    </div>

    <form class="cartao form-linha" novalidate @submit.prevent="enviar">
      <div class="campo campo-grande">
        <label for="nome-categoria">{{ editandoId ? 'Editar categoria' : 'Nova categoria' }}</label>
        <input id="nome-categoria" v-model="form.nome" maxlength="60" placeholder="Ex.: Alimentação" :class="{ invalido: erros.nome }" />
        <small v-if="erros.nome" class="erro-campo">{{ erros.nome }}</small>
      </div>

      <div class="campo">
        <label for="cor-categoria">Cor</label>
        <input id="cor-categoria" v-model="form.cor" type="color" class="seletor-cor" />
        <small v-if="erros.cor" class="erro-campo">{{ erros.cor }}</small>
      </div>

      <div class="acoes-form-linha">
        <button v-if="editandoId" type="button" class="btn btn-contorno" @click="cancelarEdicao">Cancelar</button>
        <button class="btn btn-primario" :disabled="enviando">
          {{ enviando ? 'Salvando...' : editandoId ? 'Salvar alterações' : 'Adicionar categoria' }}
        </button>
      </div>
    </form>

    <p v-if="categorias.carregando && !categorias.lista.length" class="estado">Carregando categorias...</p>
    <p v-else-if="!categorias.lista.length" class="estado vazio">
      Nenhuma categoria ainda. Crie uma acima para agrupar seus lançamentos.
    </p>

    <ul v-else class="lista">
      <li v-for="c in categorias.lista" :key="c.id" class="item" :style="{ '--cor-categoria': c.cor }">
        <div class="item-corpo">
          <h2 class="item-titulo">{{ c.nome }}</h2>
          <p class="item-meta">
            <span>{{ c.lancamentos_count }} {{ c.lancamentos_count === 1 ? "lançamento" : "lançamentos" }}</span>
          </p>
        </div>
        <div class="item-acoes">
          <button class="btn btn-contorno" @click="iniciarEdicao(c)">Editar</button>
          <button class="btn btn-contorno btn-texto-perigo" @click="alvoExclusao = c">Excluir</button>
        </div>
      </li>
    </ul>

    <ConfirmModal
      :aberto="!!alvoExclusao"
      titulo="Excluir categoria"
      :mensagem="`Excluir a categoria “${alvoExclusao?.nome}”? Os lançamentos dela não serão apagados, apenas ficarão sem categoria.`"
      :carregando="excluindo"
      @confirmar="confirmarExclusao"
      @cancelar="alvoExclusao = null"
    />
  </section>
</template>
