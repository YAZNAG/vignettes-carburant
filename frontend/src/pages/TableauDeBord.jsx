import { Link } from 'react-router-dom';
import { motion, useReducedMotion } from 'framer-motion';
import { ArrowRight, Car, KeyRound, LayoutGrid, ShieldCheck, Sparkles, Users } from 'lucide-react';
import { useAuth } from '../AuthContext';
import { Compteur } from '../components/Ui';

const RACCOURCIS = [
  { chemin: '/vehicules', libelle: 'Véhicules', permission: 'vehicule.consulter', icone: Car },
  { chemin: '/beneficiaires', libelle: 'Bénéficiaires', permission: 'beneficiaire.consulter', icone: Users },
  { chemin: '/utilisateurs', libelle: 'Utilisateurs', permission: 'utilisateur.consulter', icone: ShieldCheck },
  { chemin: '/mon-compte', libelle: 'Mon compte', permission: null, icone: KeyRound },
];

const conteneur = { hidden: {}, show: { transition: { staggerChildren: 0.08 } } };
const element = {
  hidden: { opacity: 0, y: 18, scale: 0.97 },
  show: { opacity: 1, y: 0, scale: 1, transition: { duration: 0.5, ease: [0.22, 1, 0.36, 1] } },
};

export default function TableauDeBord() {
  const { utilisateur, permissions, peut } = useAuth();
  const reduit = useReducedMotion();

  // Indicateurs calculés uniquement à partir des données déjà chargées (aucun appel API).
  const nbPermissions = Array.isArray(permissions) ? permissions.length : 0;
  const raccourcis = RACCOURCIS.filter((r) => !r.permission || peut(r.permission));
  const stats = [
    { libelle: 'Permissions accordées', valeur: nbPermissions, icone: ShieldCheck, teinte: '#6366f1' },
    { libelle: 'Raccourcis disponibles', valeur: raccourcis.length, icone: LayoutGrid, teinte: '#06b6d4' },
    { libelle: 'Double authentification', valeur: utilisateur?.totp_active ? 'Active' : 'Inactive', icone: Sparkles, teinte: '#a855f7', brut: true },
  ];

  return (
    <motion.div variants={conteneur} initial={reduit ? false : 'hidden'} animate="show">
      <motion.div className="entete-page" variants={element}>
        <div>
          <h1>
            Bonjour, <span className="texte-degrade">{utilisateur?.nom_complet}</span>
          </h1>
          <p>Bienvenue sur votre espace de gestion des vignettes carburant.</p>
        </div>
      </motion.div>

      <div className="grille-stats">
        {stats.map((s) => (
          <motion.div
            key={s.libelle}
            className="carte-stat"
            style={{ '--teinte': s.teinte }}
            variants={element}
            whileHover={reduit ? undefined : { y: -4 }}
          >
            <div className="icone-stat">
              <s.icone size={20} aria-hidden="true" />
            </div>
            <div className="valeur">{s.brut ? s.valeur : <Compteur valeur={s.valeur} />}</div>
            <div className="libelle">{s.libelle}</div>
          </motion.div>
        ))}
      </div>

      <motion.div className="carte" variants={element}>
        <h2 style={{ marginTop: 0 }}>Accès rapides</h2>
        <div className="grille-raccourcis">
          {raccourcis.map((r) => (
            <Link key={r.chemin} to={r.chemin} className="raccourci">
              <r.icone size={18} aria-hidden="true" />
              {r.libelle}
              <ArrowRight size={16} className="fleche" aria-hidden="true" />
            </Link>
          ))}
        </div>
      </motion.div>

      <motion.div className="alerte alerte-info" variants={element}>
        Les indicateurs et statistiques détaillés (dotations et sorties de vignettes) seront
        disponibles dans le lot 2.
      </motion.div>
    </motion.div>
  );
}
