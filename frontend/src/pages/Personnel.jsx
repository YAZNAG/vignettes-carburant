import ListePage, { BadgeActif } from '../components/ListePage';

const SOURCE_ROLES = '/api/roles-personnel?actif=true&par_page=300';
const SOURCE_POLES = '/api/poles?actif=true&par_page=300';
const SOURCE_CLASSIFICATIONS = '/api/classifications-poste?actif=true&par_page=300';
const SOURCE_SERVICES = '/api/services?actif=true&par_page=300';
const SOURCE_SITES = '/api/sites?actif=true&par_page=300';

const CHAMPS = [
  { type: 'section', libelle: 'Informations personnelles' },
  { nom: 'nom', libelle: 'Nom', requis: true },
  { nom: 'prenom', libelle: 'Prénom', requis: true },
  { nom: 'cin', libelle: 'CIN' },
  { nom: 'date_naissance', libelle: 'Date de naissance', type: 'date' },
  {
    nom: 'sexe',
    libelle: 'Sexe',
    type: 'select',
    options: [
      { valeur: 'M', libelle: 'Masculin' },
      { valeur: 'F', libelle: 'Féminin' },
    ],
  },
  {
    nom: 'situation_familiale',
    libelle: 'Situation familiale',
    type: 'select',
    options: ['Célibataire', 'Marié(e)', 'Divorcé(e)', 'Veuf(ve)'].map((v) => ({ valeur: v, libelle: v })),
  },
  { nom: 'telephone', libelle: 'Téléphone', type: 'tel' },
  { nom: 'email', libelle: 'E-mail', type: 'email' },
  { nom: 'adresse', libelle: 'Adresse', large: true },

  { type: 'section', libelle: 'Informations professionnelles' },
  { nom: 'matricule', libelle: 'Matricule', requis: true },
  { nom: 'fonction', libelle: 'Fonction' },
  { nom: 'role_personnel_id', libelle: 'Rôle', type: 'select', source: SOURCE_ROLES, videLibelle: 'Sélectionnez le rôle' },
  { nom: 'pole_id', libelle: 'Pôle', type: 'select', source: SOURCE_POLES, videLibelle: 'Sélectionnez le pôle' },
  {
    nom: 'classification_poste_id',
    libelle: 'Classification du poste',
    type: 'select',
    source: SOURCE_CLASSIFICATIONS,
    videLibelle: 'Sélectionnez la classification',
  },
  { nom: 'service_id', libelle: 'Service', type: 'select', source: SOURCE_SERVICES },
  { nom: 'site_id', libelle: 'Ville', type: 'select', source: SOURCE_SITES },
  { nom: 'date_recrutement', libelle: 'Date de recrutement', type: 'date' },
];

const NOMS_CHAMPS = CHAMPS.filter((c) => c.nom).map((c) => c.nom);

const COLONNES = [
  { cle: 'matricule', libelle: 'Matricule', tri: true },
  { cle: 'nom_complet', libelle: 'Nom complet', tri: 'nom' },
  { cle: 'fonction', libelle: 'Fonction' },
  { cle: 'role', libelle: 'Rôle', rendu: (l) => l.role_personnel?.libelle ?? '—' },
  { cle: 'pole', libelle: 'Pôle', rendu: (l) => l.pole?.libelle ?? '—' },
  {
    cle: 'classification',
    libelle: 'Classification',
    rendu: (l) =>
      l.classification_poste ? <span className="badge badge-bleu">{l.classification_poste.libelle}</span> : '—',
  },
  { cle: 'telephone', libelle: 'Téléphone' },
  { cle: 'actif', libelle: 'État', rendu: (l) => <BadgeActif actif={l.actif !== false} /> },
];

const FILTRES = [
  { nom: 'role_personnel_id', libelle: 'Rôle', source: SOURCE_ROLES },
  { nom: 'pole_id', libelle: 'Pôle', source: SOURCE_POLES },
  { nom: 'classification_poste_id', libelle: 'Classification', source: SOURCE_CLASSIFICATIONS },
  {
    nom: 'actif',
    libelle: 'État',
    options: [
      { valeur: 'true', libelle: 'Actif' },
      { valeur: 'false', libelle: 'Inactif' },
    ],
  },
];

export default function Personnel() {
  return (
    <ListePage
      titre="Personnel"
      ressource="personnels"
      domaine="personnel"
      colonnes={COLONNES}
      filtres={FILTRES}
      champs={CHAMPS}
      libelleCreation="Nouveau membre du personnel"
      preparerFormulaire={(l) => Object.fromEntries(NOMS_CHAMPS.map((n) => [n, l[n] ?? null]))}
    />
  );
}
