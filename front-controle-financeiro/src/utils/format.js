export function formatarData(iso) {
  if (!iso) return ''
  const [ano, mes, dia] = iso.split('-')
  return `${dia}/${mes}/${ano}`
}

const moeda = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' })
export const formatarMoeda = (valor) => moeda.format(valor ?? 0)

/** Mês atual no formato YYYY-MM (valor do <input type="month">). */
export function mesAtual() {
  const hoje = new Date()
  return `${hoje.getFullYear()}-${String(hoje.getMonth() + 1).padStart(2, '0')}`
}

/** Data de hoje (local) no formato YYYY-MM-DD. */
export function hoje() {
  return new Date().toLocaleDateString('sv-SE')
}

export const TIPOS = { receita: 'Receita', despesa: 'Despesa' }
