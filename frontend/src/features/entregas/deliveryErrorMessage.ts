type ApiErrorLike = {
  details?: unknown
  message?: unknown
  status?: unknown
}

export function deliveryErrorMessage(error: unknown, fallback: string): string {
  const apiError = apiErrorLike(error)
  const status = typeof apiError?.status === 'number' ? apiError.status : null
  const fields = status === 422 ? deliveryValidationFields(apiError?.details) : []

  if (fields.includes('final_fee_cents')) return 'Informe a taxa final.'
  if (fields.some((field) => field === 'latitude' || field === 'longitude')) return 'Informe a localização da entrega antes de calcular a rota.'
  if (fields.includes('address')) return 'Informe o endereço antes de calcular a rota.'
  if (fields.some((field) => field === 'origin' || field.startsWith('origin.'))) return 'Informe a origem do restaurante antes de calcular a rota.'
  if (fields.some((field) => field === 'rate_per_km_cents' || field === 'distance_bands' || field.startsWith('distance_bands.'))) return 'Revise os valores da taxa de entrega.'
  if (fields.some((field) => ['street', 'number', 'neighborhood', 'city', 'state'].includes(field))) return 'Informe rua, número, bairro, cidade e estado do endereço.'

  if (status === 401) return 'Sua sessão expirou. Entre novamente.'
  if (status === 403) return 'Seu usuário não tem permissão para realizar esta ação.'
  if (status === 404) return 'A entrega ou o endereço selecionado não está mais disponível. Atualize a tela.'
  if (status !== null && status >= 500) return 'O backend não conseguiu concluir a solicitação.'
  if (error instanceof TypeError) return 'Não foi possível conectar ao backend. Confirme se o servidor está em execução.'

  const message = typeof apiError?.message === 'string' && apiError.message.trim() !== ''
    ? apiError.message
    : fallback

  return /validation\.[a-z_]+|\(and \d+ more errors?\)/i.test(message) ? fallback : message
}

function apiErrorLike(error: unknown): ApiErrorLike | null {
  return typeof error === 'object' && error !== null ? error : null
}

function deliveryValidationFields(details: unknown): string[] {
  if (typeof details !== 'object' || details === null || !('errors' in details)) return []
  const errors = details.errors
  return typeof errors === 'object' && errors !== null ? Object.keys(errors) : []
}
