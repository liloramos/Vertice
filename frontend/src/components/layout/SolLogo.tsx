type SolLogoProps = {
  compact?: boolean
}

export function SolLogo({ compact = false }: SolLogoProps) {
  return (
    <div className="sol-logo">
      <img
        className={compact ? 'sol-logo__compact' : 'sol-logo__navbar'}
        src={compact ? '/favicon.svg' : '/vertice.svg'}
        alt="Vértice"
      />
    </div>
  )
}
