import ListePage, { BadgeActif } from '../components/ListePage';

const SOURCE_EXERCICES = '/api/exercices?par_page=100&tri=annee&sens=desc';
const SOURCE_VEHICULES = '/api/vehicules?actif=true&par_page=100&tri=immatriculation';
const SOURCE_SERVICES = '/api/services?actif=true&par_page=300';
const SOURCE_MARQUES = '/api/marques?actif=true&par_page=300';
const SOURCE_SITES = '/api/sites?actif=true&par_page=300';

const optionExercice = (e) => ({ valeur: e.id, libelle: e.libelle || String(e.annee) });
const optionVehicule = (v) => ({ valeur: v.id, libelle: v.immatriculation });
const ETATS = ['OK', 'Non', 'En cours'].map((v) => ({ valeur: v, libelle: v }));
const CARBURANTS = ['Gasoil', 'Essence', 'Hybride', 'Électrique'].map((v) => ({ valeur: v, libelle: v }));

const date = (d) => (d ? new Date(d).toLocaleDateString('fr-FR') : null);
const dh = (n) => (n == null ? '—' : `${Number(n).toLocaleString('fr-FR')} DH`);
const Etat = ({ v }) => (
  <span className={`badge ${v === 'OK' ? 'badge-actif' : v === 'En cours' ? 'badge-orange' : 'badge-inactif'}`}>{v}</span>
);

const CHAMPS = [
  { nom: 'exercice_id', libelle: 'Exercice', type: 'select', source: SOURCE_EXERCICES, mapper: optionExercice, requis: true },
  { nom: 'vehicule_id', libelle: 'Véhicule (matricule)', type: 'select', source: SOURCE_VEHICULES, mapper: optionVehicule, requis: true },
  { nom: 'date_visite_technique', libelle: 'Date dernière visite technique', type: 'date' },
  { nom: 'visite_observation', libelle: 'Visite technique (si pas de date)', aide: 'Ex. : Pas encore' },
  { nom: 'assurance', libelle: 'Assurance', type: 'select', options: ETATS, requis: true },
  { nom: 'taxe', libelle: 'Taxe', type: 'select', options: ETATS, requis: true },
  { nom: 'observation', libelle: 'Observation', type: 'textarea', large: true },
];

const COLONNES = [
  { cle: 'marque', libelle: 'Marque', rendu: (l) => [l.vehicule?.marque?.libelle, l.vehicule?.modele].filter(Boolean).join(' ') || '—' },
  { cle: 'type', libelle: 'Type', rendu: (l) => (l.vehicule?.type_carburant === 'Gasoil' ? 'Diesel' : l.vehicule?.type_carburant) ?? '—' },
  { cle: 'matricule', libelle: 'Matricule', rendu: (l) => <strong>{l.vehicule?.immatriculation}</strong> },
  { cle: 'cv', libelle: 'Puissance fiscale', rendu: (l) => l.vehicule?.puissance_fiscale ?? '—' },
  { cle: 'annee', libelle: "Année d'acquisition", rendu: (l) => l.vehicule?.annee_acquisition ?? '—' },
  { cle: 'circulation', libelle: 'Mise en circulation', rendu: (l) => date(l.vehicule?.date_mise_en_service) ?? '—' },
  { cle: 'cout', libelle: "Coût d'acquisition", rendu: (l) => dh(l.vehicule?.cout_acquisition) },
  { cle: 'affectation', libelle: 'Affectation', rendu: (l) => l.vehicule?.service?.libelle ?? '—' },
  {
    cle: 'visite', libelle: 'Dernière visite technique', tri: 'date_visite_technique',
    rendu: (l) => date(l.date_visite_technique) ?? <span className="badge badge-orange">{l.visite_observation || 'Non renseignée'}</span>,
  },
  { cle: 'assurance', libelle: 'Assurance', rendu: (l) => <Etat v={l.assurance} /> },
  { cle: 'taxe', libelle: 'Taxe', rendu: (l) => <Etat v={l.taxe} /> },
  { cle: 'exercice', libelle: 'Exercice', rendu: (l) => l.exercice?.annee ?? '—' },
  { cle: 'actif', libelle: 'État', rendu: (l) => <BadgeActif actif={l.actif !== false} /> },
];

const FILTRES = [
  { nom: 'exercice_id', libelle: 'Exercice', source: SOURCE_EXERCICES, mapper: optionExercice },
  { nom: 'vehicule_id', libelle: 'Matricule', source: SOURCE_VEHICULES, mapper: optionVehicule },
  { nom: 'service_id', libelle: 'Affectation', source: SOURCE_SERVICES },
  { nom: 'marque_id', libelle: 'Marque', source: SOURCE_MARQUES },
  { nom: 'type_carburant', libelle: 'Carburant', options: CARBURANTS },
  { nom: 'site_id', libelle: 'Ville', source: SOURCE_SITES },
  { nom: 'visite', libelle: 'Visite technique', options: [{ valeur: 'faite', libelle: 'Faite' }, { valeur: 'a_faire', libelle: 'Pas encore' }] },
  { nom: 'assurance', libelle: 'Assurance', options: ETATS },
  { nom: 'taxe', libelle: 'Taxe', options: ETATS },
];

export default function SituationParc() {
  return (
    <ListePage
      titre="Situation du parc auto"
      ressource="situations-parc"
      domaine="situation_parc"
      colonnes={COLONNES}
      filtres={FILTRES}
      champs={CHAMPS}
      libelleCreation="Nouvelle situation"
      preparerFormulaire={(l) => ({
        exercice_id: l.exercice_id,
        vehicule_id: l.vehicule_id,
        date_visite_technique: l.date_visite_technique,
        visite_observation: l.visite_observation,
        assurance: l.assurance,
        taxe: l.taxe,
        observation: l.observation,
      })}
    />
  );
}
