import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: { Accept: 'application/json' },
})

api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token')
  if (token) config.headers.Authorization = `Bearer ${token}`
  return config
})

api.interceptors.response.use(
  (resposta) => resposta,
  (erro) => {
    // Token expirado ou inválido: limpa a sessão e volta para o login.
    if (erro.response?.status === 401 && !window.location.pathname.startsWith('/login')) {
      localStorage.removeItem('token')
      localStorage.removeItem('user')
      window.location.href = '/login'
    }
    return Promise.reject(erro)
  },
)

/** Extrai a mensagem principal de um erro de requisição. */
export function mensagemDeErro(erro) {
  if (!erro.response) return 'Não foi possível conectar ao servidor. Verifique sua conexão.'
  const dados = erro.response.data || {}
  if (dados.errors) return Object.values(dados.errors)[0][0]
  return dados.message || 'Algo deu errado. Tente novamente.'
}

/** Devolve os erros de validação (422) no formato { campo: 'mensagem' }. */
export function errosDeCampos(erro) {
  const brutos = erro.response?.data?.errors || {}
  return Object.fromEntries(Object.entries(brutos).map(([campo, msgs]) => [campo, msgs[0]]))
}

export default api
