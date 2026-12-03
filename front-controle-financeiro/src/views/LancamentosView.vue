<script setup>
import { onMounted, ref, watch } from 'vue'
import { useLancamentosStore } from '../stores/lancamentos'
import { useCategoriasStore } from '../stores/categorias'
import { useNotificacaoStore } from '../stores/notificacao'
import { mensagemDeErro } from '../services/api'
import { TIPOS, formatarData, formatarMoeda, mesAtual } from '../utils/format'
import ConfirmModal from '../components/ConfirmModal.vue'

const lancamentos = useLancamentosStore()
const categorias = useCategoriasStore()
const notificacao = useNotificacaoStore()

const alvoExclusao = ref(null)
const excluindo = ref(false)
let temporizador

async function carregar() {
  try {
    await lancamentos.carregar()
  } catch (e) {
    notificacao.erro(mensagemDeErro(e))
  }
}

onMounted(async () => {
  try {
    await categorias.carregar()
  } catch (e) {
    notificacao.erro(mensagemDeErro(e))
  }
  await carregar()
})

watch(() => [lancamentos.filtros.mes, lancamentos.filtros.tipo, lancamentos.filtros.categoria_id], carregar)
watch(
  () => lancamentos.filtros.busca,
  () => {
    clearTimeout(temporizador)
    temporizador = setTimeout(carregar, 350)
  },
)

function limparFiltros() {
  lancamentos.filtros = { mes: mesAtual(), tipo: '', categoria_id: '', busca: '' }
}

const filtrando = () => {
  const f = lancamentos.filtros
  return f.tipo !== '' || f.categoria_id !== '' || f.busca !== '' || f.mes !== mesAtual()
}

async function confirmarExclusao() {
  excluindo.value = true
  try {
    notificacao.sucesso(await lancamentos.excluir(alvoExclusao.value.id))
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
      <h1>Lançamentos</h1>
      <RouterLink to="/lancamentos/novo" class="btn btn-primario">Novo lançamento</RouterLink>
    </div>

    <div class="resumo">
      <div class="resumo-item">
        <span>Receitas</span>
        <strong class="valor-receita">{{ formatarMoeda(lancamentos.resumo.receitas) }}</strong>
      </div>
      <div class="resumo-item">
        <span>Despesas</span>
        <strong class="valor-despesa">{{ formatarMoeda(lancamentos.resumo.despesas) }}</strong>
      </div>
      <div class="resumo-item resumo-saldo">
        <span>Saldo</span>
        <strong :class="lancamentos.resumo.saldo < 0 ? 'valor-despesa' : 'valor-receita'">
          {{ formatarMoeda(lancamentos.resumo.saldo) }}
        </strong>
      </div>
    </div>

    <div class="filtros">
      <input v-model="lancamentos.filtros.mes" type="month" aria-label="Mês" />
      <select v-model="lancamentos.filtros.tipo" aria-label="Filtrar por tipo">
        <option value="">Receitas e despesas</option>
        <option v-for="(rotulo, valor) in TIPOS" :key="valor" :value="valor">{{ rotulo }}s</option>
      </select>
      <select v-model="lancamentos.filtros.categoria_id" aria-label="Filtrar por categoria">
        <option value="">Todas as categorias</option>
        <option v-for="c in categorias.lista" :key="c.id" :value="c.id">{{ c.nome }}</option>
      </select>
      <input v-model="lancamentos.filtros.busca" type="search" placeholder="Buscar pela descrição" aria-label="Buscar pela descrição" />
    </div>
    <p v-if="filtrando()" class="limpar-filtros">
      <button class="btn btn-contorno" @click="limparFiltros">Limpar filtros</button>
    </p>

    <p v-if="lancamentos.carregando && !lancamentos.lista.length" class="estado">Carregando lançamentos...</p>

    <div v-else-if="!lancamentos.lista.length" class="estado vazio">
      <template v-if="filtrando()">
        <p>Nenhum lançamento encontrado com esses filtros.</p>
      </template>
      <template v-else>
        <p>Nenhum lançamento neste mês. Registre sua primeira receita ou despesa.</p>
        <RouterLink to="/lancamentos/novo" class="btn btn-primario">Novo lançamento</RouterLink>
      </template>
    </div>

    <ul v-else class="lista">
      <li
        v-for="l in lancamentos.lista"
        :key="l.id"
        class="item"
        :style="{ '--cor-categoria': l.categoria?.cor || 'var(--linha)' }"
      >
        <div class="item-corpo">
          <h2 class="item-titulo">{{ l.descricao }}</h2>
          <p class="item-meta">
            <span>{{ formatarData(l.data) }}</span>
            <span>{{ l.categoria?.nome || 'Sem categoria' }}</span>
          </p>
          <p v-if="l.observacao" class="item-descricao">{{ l.observacao }}</p>
        </div>

        <strong class="item-valor" :class="l.tipo === 'receita' ? 'valor-receita' : 'valor-despesa'">
          {{ l.tipo === 'receita' ? '+' : '−' }} {{ formatarMoeda(l.valor) }}
        </strong>

        <div class="item-acoes">
          <RouterLink :to="{ name: 'lancamento-editar', params: { id: l.id } }" class="btn btn-contorno">Editar</RouterLink>
          <button class="btn btn-contorno btn-texto-perigo" @click="alvoExclusao = l">Excluir</button>
        </div>
      </li>
    </ul>

    <ConfirmModal
      :aberto="!!alvoExclusao"
      titulo="Excluir lançamento"
      :mensagem="`Excluir o lançamento “${alvoExclusao?.descricao}”? Essa ação não pode ser desfeita.`"
      :carregando="excluindo"
      @confirmar="confirmarExclusao"
      @cancelar="alvoExclusao = null"
    />
  </section>
</template>
