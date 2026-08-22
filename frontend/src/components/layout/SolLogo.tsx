type SolLogoProps = {
  compact?: boolean
}

export function SolLogo({ compact = false }: SolLogoProps) {
  return (
    <div aria-label="Vertice" className={compact ? 'sol-logo sol-logo--compact' : 'sol-logo'}>
      <span aria-hidden="true" className="sol-logo__lettermark">V</span>
      {compact ? null : (
        <span className="sol-logo__wordmark">
          <strong>Vertice</strong>
          <small>CRM operacional</small>
        </span>
      )}
    </div>
  )
}
