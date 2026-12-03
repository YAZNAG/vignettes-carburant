import { useCallback, useEffect, useRef, useState } from 'react';
import { NavLink, Outlet, useLocation } from 'react-router-dom';
import { motion, useReducedMotion } from 'framer-motion';
import {
  BadgeCheck, Building2, Contact, Layers, Network, CalendarRange, Car, CarFront, ClipboardList, FileUp, Fuel, LayoutDashboard, LogOut, Menu,
  MapPin, Moon, Settings, ShieldCheck, Sun, Tag, Timer, Truck, UserCircle, Users, X, LogIn,
} from 'lucide-react';
import { useTheme } from './Ui';
import api, { surActiviteApi } from '../api';
import { useAuth } from '../AuthContext';
import { Modal } from './Modal';

const ENTREES_MENU = [
  { chemin: '/', icone: LayoutDashboard, libelle: 'Tableau de bord', permission: null },
  { chemin: '/vehicules', icone: Car, libelle: 'Véhicules', permission: 'vehicule.consulter' },
  { chemin: '/situation-parc', icone: CarFront, libelle: 'Situation du parc auto', permission: 'situation_parc.consulter' },
  { chemin: '/marques', icone: Tag, libelle: 'Marques', permission: 'marque.consulter' },
  { chemin: '/beneficiaires', icone: Users, libelle: 'Bénéficiaires', permission: 'beneficiaire.consulter' },
  { chemin: '/personnel', icone: Contact, libelle: 'Personnel', permission: 'personnel.consulter' },
  { chemin: '/roles-personnel', icone: BadgeCheck, libelle: 'Rôles du personnel', permission: 'role_personnel.consulter' },
  { chemin: '/poles', icone: Network, libelle: 'Pôles', permission: 'pole.consulter' },
  { chemin: '/classifications-poste', icone: Layers, libelle: 'Classifications de poste', permission: 'classification_poste.consulter' },
  { chemin: '/types-vignette', icone: Fuel, libelle: 'Types de vignette', permission: 'type_vignette.consulter' },
  { chemin: '/motifs-sortie', icone: LogIn, libelle: 'Motifs de sortie', permission: 'motif_sortie.consulter' },
  { chemin: '/fournisseurs', icone: Truck, libelle: 'Fournisseurs', permission: 'fournisseur.consulter' },
  { chemin: '/exercices', icone: CalendarRange, libelle: 'Exercices', permission: 'exercice.consulter' },
  { chemin: '/services', icone: Building2, libelle: 'Services', permission: 'service.consulter' },
  { chemin: '/sites', icone: MapPin, libelle: 'Villes', permission: 'site.consulter' },
  { chemin: '/import', icone: FileUp, libelle: 'Import', permission: 'referentiel.importer' },
  { chemin: '/utilisateurs', icone: ShieldCheck, libelle: 'Utilisateurs', permission: 'utilisateur.consulter' },
  { chemin: '/audit', icone: ClipboardList, libelle: "Journal d'audit", permission: 'audit.consulter' },
  { chemin: '/parametres', icone: Settings, libelle: 'Paramètres', permission: 'parametre.consulter' },
  { chemin: '/mon-compte', icone: UserCircle, libelle: 'Mon compte', permission: null },
];

function formaterCompteARebours(secondes) {
  const m = Math.floor(secondes / 60);
  const s = secondes % 60;
  return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
}

export default function Layout() {
  const { utilisateur, session, peut, deconnecter } = useAuth();
  const [exerciceCourant, setExerciceCourant] = useState(null);
  const [secondesRestantes, setSecondesRestantes] = useState(null);
  const [avertissementVisible, setAvertissementVisible] = useState(false);
  const [menuOuvert, setMenuOuvert] = useState(false);
  const echeanceRef = useRef(null);
  const avertissementRejeteRef = useRef(false);
  const emplacement = useLocation();
  const [theme, basculerTheme] = useTheme();
  const reduit = useReducedMotion();

  const inactiviteMinutes = session?.inactivite_minutes || 30;

  const reinitialiserMinuterie = useCallback(() => {
    echeanceRef.current = Date.now() + inactiviteMinutes * 60 * 1000;
    avertissementRejeteRef.current = false;
    setAvertissementVisible(false);
  }, [inactiviteMinutes]);

  // Réinitialise la minuterie à chaque réponse API réussie.
  useEffect(() => {
    reinitialiserMinuterie();
    surActiviteApi(reinitialiserMinuterie);
    return () => surActiviteApi(null);
  }, [reinitialiserMinuterie]);

  // Tic-tac de la minuterie.
  useEffect(() => {
    const minuterie = setInterval(() => {
      if (!echeanceRef.current) return;
      const restantes = Math.max(0, Math.round((echeanceRef.current - Date.now()) / 1000));
      setSecondesRestantes(restantes);
      if (restantes === 0) {
        echeanceRef.current = null;
        deconnecter();
      } else if (restantes <= 120 && !avertissementRejeteRef.current) {
        setAvertissementVisible(true);
      }
    }, 1000);
    return () => clearInterval(minuterie);
  }, [deconnecter]);

  // Exercice en cours.
  useEffect(() => {
    if (!peut('exercice.consulter')) return;
    (async () => {
      try {
        const reponse = await api.get('/api/exercices', { params: { statut: 'ouvert' } });
        setExerciceCourant(reponse.data?.data?.[0] || null);
      } catch {
        setExerciceCourant(null);
      }
    })();
  }, [peut]);

  // Referme le menu mobile à chaque navigation.
  useEffect(() => {
    setMenuOuvert(false);
  }, [emplacement.pathname]);

  const prolongerSession = async () => {
    try {
      await api.get('/api/auth/me');
      // La minuterie est réinitialisée par l'intercepteur de réponse.
    } catch {
      // L'intercepteur gère la redirection en cas de 401.
    }
  };

  const entreesVisibles = ENTREES_MENU.filter((e) => !e.permission || peut(e.permission));

  return (
    <div className="disposition">
      <aside className={`menu-lateral${menuOuvert ? ' ouvert' : ''}`}>
        <div className="menu-titre">
          <span className="menu-logo" aria-hidden="true">
            <Fuel size={20} />
          </span>
          <span>
            Vignettes
            <small>Carburant</small>
          </span>
        </div>
        <nav className="menu-nav">
          {entreesVisibles.map((entree) => (
            <NavLink
              key={entree.chemin}
              to={entree.chemin}
              end={entree.chemin === '/'}
              className={({ isActive }) => (isActive ? 'actif' : '')}
            >
              {({ isActive }) => (
                <>
                  {isActive && (
                    <motion.span
                      layoutId="pastille-menu"
                      className="pastille-active"
                      transition={{ type: 'spring', stiffness: 420, damping: 34 }}
                    />
                  )}
                  <entree.icone size={18} aria-hidden="true" />
                  <span>{entree.libelle}</span>
                </>
              )}
            </NavLink>
          ))}
        </nav>
        <div className="menu-pied">© Gestion des vignettes carburant</div>
      </aside>
      {menuOuvert && <div className="voile-menu" onClick={() => setMenuOuvert(false)} />}

      <div className="contenu-principal">
        <header className="bandeau">
          <div className="bandeau-infos">
            <button
              type="button"
              className="bouton-icone menu-bouton-mobile"
              onClick={() => setMenuOuvert((o) => !o)}
              aria-label={menuOuvert ? 'Fermer le menu' : 'Ouvrir le menu'}
              aria-expanded={menuOuvert}
            >
              {menuOuvert ? <X size={20} /> : <Menu size={20} />}
            </button>
            <span className="avatar" aria-hidden="true">
              {(utilisateur?.nom_complet || '?')
                .split(' ')
                .map((m) => m[0])
                .slice(0, 2)
                .join('')
                .toUpperCase()}
            </span>
            <div>
              <div className="bandeau-utilisateur">{utilisateur?.nom_complet}</div>
              <div className="bandeau-role">{utilisateur?.role?.libelle}</div>
            </div>
            {exerciceCourant && (
              <span className="bandeau-exercice">
                Exercice en cours : {exerciceCourant.libelle || exerciceCourant.annee}
              </span>
            )}
          </div>
          <div className="bandeau-infos">
            {secondesRestantes !== null && (
              <span
                className={`bandeau-session${secondesRestantes <= 120 ? ' session-alerte' : ''}`}
                title="Temps restant avant expiration de la session"
              >
                <Timer size={14} aria-hidden="true" />
                {formaterCompteARebours(secondesRestantes)}
              </span>
            )}
            <button
              type="button"
              className="bouton-icone"
              onClick={basculerTheme}
              aria-label={theme === 'sombre' ? 'Passer en mode clair' : 'Passer en mode sombre'}
              title={theme === 'sombre' ? 'Mode clair' : 'Mode sombre'}
            >
              {theme === 'sombre' ? <Sun size={18} /> : <Moon size={18} />}
            </button>
            <button type="button" className="btn btn-secondaire btn-petit" onClick={deconnecter}>
              <LogOut size={15} aria-hidden="true" />
              Déconnexion
            </button>
          </div>
        </header>

        <main className="zone-page">
          <motion.div
            key={emplacement.pathname}
            initial={reduit ? false : { opacity: 0, y: 14 }}
            animate={{ opacity: 1, y: 0 }}
            transition={{ duration: 0.35, ease: [0.22, 1, 0.36, 1] }}
          >
            <Outlet />
          </motion.div>
        </main>
      </div>

      {avertissementVisible && (
        <Modal
          titre="Votre session va expirer"
          onFermer={() => {
            avertissementRejeteRef.current = true;
            setAvertissementVisible(false);
          }}
          pied={
            <>
              <button type="button" className="btn btn-secondaire" onClick={deconnecter}>
                Se déconnecter
              </button>
              <button type="button" className="btn" onClick={prolongerSession}>
                Prolonger
              </button>
            </>
          }
        >
          <p>
            Votre session expirera dans {formaterCompteARebours(secondesRestantes || 0)} par manque
            d'activité. Souhaitez-vous la prolonger ?
          </p>
        </Modal>
      )}
    </div>
  );
}
