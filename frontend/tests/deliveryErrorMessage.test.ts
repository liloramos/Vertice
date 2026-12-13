import assert from 'node:assert/strict'
import test from 'node:test'
import { deliveryErrorMessage } from '../src/features/entregas/deliveryErrorMessage.ts'

test('converts the two missing coordinate errors into an operational message', () => {
  const error = Object.assign(new Error('validation.required (and 1 more error)'), {
    status: 422,
    details: {
      errors: {
        latitude: ['validation.required'],
        longitude: ['validation.required'],
      },
    },
  })

  const message = deliveryErrorMessage(error, 'Não foi possível calcular a entrega. Revise o endereço.')

  assert.equal(message, 'Informe a localização da entrega antes de calcular a rota.')
  assert.doesNotMatch(message, /validation\.|and 1 more error/)
})

test('converts numeric coordinate validation into the same operational guidance', () => {
  const error = Object.assign(new Error('validation.numeric (and 1 more error)'), {
    status: 422,
    details: {
      errors: {
        latitude: ['validation.numeric'],
        longitude: ['validation.numeric'],
      },
    },
  })

  const message = deliveryErrorMessage(error, 'Não foi possível calcular a entrega. Revise o endereço.')

  assert.equal(message, 'Informe a localização da entrega antes de calcular a rota.')
  assert.doesNotMatch(message, /validation\.|and 1 more error/)
})

test('identifies a missing final fee without exposing Laravel validation keys', () => {
  const error = Object.assign(new Error('validation.required'), {
    status: 422,
    details: { errors: { final_fee_cents: ['validation.required'] } },
  })

  assert.equal(deliveryErrorMessage(error, 'Não foi possível ajustar a taxa.'), 'Informe a taxa final.')
})

test('identifies invalid distance-band pricing without exposing validation details', () => {
  const error = Object.assign(new Error('validation.required (and 1 more error)'), {
    status: 422,
    details: { errors: { distance_bands: ['validation.required', 'validation.min.array'] } },
  })

  assert.equal(deliveryErrorMessage(error, 'Não foi possível salvar a configuração.'), 'Revise os valores da taxa de entrega.')
})

test('preserves a concrete delivery domain error', () => {
  const error = Object.assign(new Error('Calcule a rota antes de ajustar a taxa de entrega.'), {
    status: 422,
    details: { message: 'Calcule a rota antes de ajustar a taxa de entrega.' },
  })

  assert.equal(deliveryErrorMessage(error, 'Não foi possível ajustar a taxa.'), 'Calcule a rota antes de ajustar a taxa de entrega.')
})
