import { useEffect, useState } from 'react';
import { animate, useReducedMotion } from 'framer-motion';

/** Lignes de squelette pour un tableau en cours de chargement. */
export function LignesSquelette({ colonnes = 4, lignes = 5 }) {
  return Array.from({ length: lignes }, (_, i) => (
    <tr key={i} className="squelette-ligne" aria-hidden={i > 0 ? 'true' : undefined}>
      {Array.from({ length: colonnes }, (_, j) => (
        <td key={j}>
          {i === 0 && j === 0 && <span className="sr-only">Chargement…</span>}
          <span className="squelette" style={{ width: `${55 + ((i * 7 + j * 13) % 40)}%` }} />
        </td>
      ))}
    </tr>
  ));
}

/** Indicateur de chargement plein écran ou en bloc. */
export function Chargement({ plein = false }) {
  return (
    <div className={`chargement${plein ? ' chargement-plein' : ''}`} role="status">
      <div>
        <div className="anneau" />
        <p>Chargement…</p>
      </div>
    </div>
  );
}

/** Nombre qui s'incrémente jusqu'à sa valeur. */
export function Compteur({ valeur }) {
  const reduit = useReducedMotion();
  const [affiche, setAffiche] = useState(reduit ? valeur : 0);
  useEffect(() => {
    if (reduit) {
      setAffiche(valeur);
      return undefined;
    }
    const controle = animate(0, valeur, {
      duration: 1.4,
      ease: [0.22, 1, 0.36, 1],
      onUpdate: (v) => setAffiche(Math.round(v)),
    });
    return () => controle.stop();
  }, [valeur, reduit]);
  return <span>{affiche.toLocaleString('fr-FR')}</span>;
}

const CLE_THEME = 'theme-vignettes';

/** Thème clair / sombre persistant. */
export function useTheme() {
  const [theme, setTheme] = useState(
    () => document.documentElement.getAttribute('data-theme') || 'clair'
  );
  useEffect(() => {
    document.documentElement.setAttribute('data-theme', theme);
    try {
      localStorage.setItem(CLE_THEME, theme);
    } catch {
      /* stockage indisponible */
    }
  }, [theme]);
  return [theme, () => setTheme((t) => (t === 'sombre' ? 'clair' : 'sombre'))];
}
