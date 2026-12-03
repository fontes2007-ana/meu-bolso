<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useLancamentosStore } from '../stores/lancamentos'
import { useCategoriasStore } from '../stores/categorias'
import { useNotificacaoStore } from '../stores/notificacao'
import { errosDeCampos, mensagemDeErro } from '../services/api'
import { TIPOS, hoje } from '../utils/format'

const lancamentos = useLancamentosStore()
const categorias = useCategoriasStore()
const notificacao = useNotificacaoStore()
const route = useRoute()
const router = useRouter()

const id = route.params.id
const editando = computed(() => !!id)

const form = reactive({
  descricao: '',
  valor: '',
  tipo: 'despesa',
  data: hoje(),
  categoria_id: '',
  observacao: '',
})
const erros = ref({})
const carregando = ref(editando.value)
const enviando = ref(false)

onMounted(async () => {
  try {
    await categorias.carregar()
    if (editando.value) {
      const l = await lancamentos.buscar(id)
      Object.assign(form, {
        descricao: l.descricao,
        valor: l.valor,
        tipo: l.tipo,
        data: l.data,
        categoria_id: l.categoria_id ?? '',
        observacao: l.observacao || '',
      })
    }
  } catch (e) {
    notificacao.erro(mensagemDeErro(e))
    router.replace({ name: 'lancamentos' })
  } finally {
    carregando.value = false
  }
})

async function enviar() {
  erros.value = {}
  enviando.value = true
  const dados = {
    ...form,
    categoria_id: form.categoria_id || null,
    observacao: form.observacao || null,
  }
  try {
    const mensagem = editando.value
      ? await lancamentos.atualizar(id, dados)
      : await lancamentos.criar(dados)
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
  <section class="cartao">
    <h1>{{ editando ? 'Editar lançamento' : 'Novo lançamento' }}</h1>

    <p v-if="carregando" class="estado">Carregando...</p>

    <form v-else novalidate @submit.prevent="enviar">
      <div class="campo">
        <span class="rotulo">Tipo</span>
        <div class="opcoes-tipo" role="radiogroup" aria-label="Tipo">
          <label v-for="(rotulo, valor) in TIPOS" :key="valor" class="opcao" :class="{ ativa: form.tipo === valor }">
            <input v-model="form.tipo" type="radio" name="tipo" :value="valor" />
            {{ rotulo }}
          </label>
        </div>
        <small v-if="erros.tipo" class="erro-campo">{{ erros.tipo }}</small>
      </div>

      <div class="campo">
        <label for="descricao">Descrição</label>
        <input id="descricao" v-model="form.descricao" maxlength="120" placeholder="Ex.: Mercado, Salário" :class="{ invalido: erros.descricao }" />
        <small v-if="erros.descricao" class="erro-campo">{{ erros.descricao }}</small>
      </div>

      <div class="grade-campos">
        <div class="campo">
          <label for="valor">Valor (R$)</label>
          <input id="valor" v-model="form.valor" type="number" step="0.01" min="0.01" inputmode="decimal" :class="{ invalido: erros.valor }" />
          <small v-if="erros.valor" class="erro-campo">{{ erros.valor }}</small>
        </div>

        <div class="campo">
          <label for="data">Data</label>
          <input id="data" v-model="form.data" type="date" :class="{ invalido: erros.data }" />
          <small v-if="erros.data" class="erro-campo">{{ erros.data }}</small>
        </div>
      </div>

      <div class="campo">
        <label for="categoria">Categoria <span class="opcional">(opcional)</span></label>
        <select id="categoria" v-model="form.categoria_id" :class="{ invalido: erros.categoria_id }">
          <option value="">Sem categoria</option>
          <option v-for="c in categorias.lista" :key="c.id" :value="c.id">{{ c.nome }}</option>
        </select>
        <small v-if="erros.categoria_id" class="erro-campo">{{ erros.categoria_id }}</small>
      </div>

      <div class="campo">
        <label for="observacao">Observação <span class="opcional">(opcional)</span></label>
        <textarea id="observacao" v-model="form.observacao" rows="3" maxlength="500" :class="{ invalido: erros.observacao }" />
        <small v-if="erros.observacao" class="erro-campo">{{ erros.observacao }}</small>
      </div>

      <div class="acoes-form">
        <RouterLink to="/lancamentos" class="btn btn-contorno">Cancelar</RouterLink>
        <button class="btn btn-primario" :disabled="enviando">
          {{ enviando ? 'Salvando...' : editando ? 'Salvar alterações' : 'Criar lançamento' }}
        </button>
      </div>
    </form>
  </section>
</template>
