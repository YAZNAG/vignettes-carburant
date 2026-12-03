import ListePage, { BadgeActif } from '../components/ListePage';

const SOURCE_SERVICES = '/api/services?actif=true&par_page=300';
const SOURCE_PERSONNEL = '/api/personnels?actif=true&par_page=300&tri=nom';
const optionPersonnel = (p) => ({ valeur: p.id, libelle: `${p.matricule} — ${p.nom} ${p.prenom}` });
const SOURCE_ROLES = '/api/roles-personnel?actif=true&par_page=300';
const SOURCE_SITES = '/api/sites?actif=true&par_page=300';

const CHAMPS = [
  { nom: 'personnel_id', libelle: 'Personnel', type: 'select', source: SOURCE_PERSONNEL, mapper: optionPersonnel, videLibelle: '— Choisir dans le personnel —', aide: 'Matricule, nom et prénom sont repris de la fiche du personnel.' },
  { nom: 'matricule', libelle: 'Matricule (hors personnel)' },
  { nom: 'nom', libelle: 'Nom (hors personnel)' },
  { nom: 'prenom', libelle: 'Prénom (hors personnel)' },
  { nom: 'role_personnel_id', libelle: 'Rôle', type: 'select', source: SOURCE_ROLES },
  { nom: 'service_id', libelle: 'Service', type: 'select', source: SOURCE_SERVICES },
  { nom: 'site_id', libelle: 'Ville', type: 'select', source: SOURCE_SITES },
  { nom: 'telephone', libelle: 'Téléphone', type: 'tel' },
];

const COLONNES = [
  { cle: 'matricule', libelle: 'Matricule', tri: true },
  { cle: 'nom_complet', libelle: 'Nom complet', tri: 'nom' },
  { cle: 'role', libelle: 'Rôle', rendu: (l) => l.role_personnel?.libelle ?? '—' },
  { cle: 'service', libelle: 'Service', rendu: (l) => l.service?.libelle ?? '—' },
  { cle: 'site', libelle: 'Ville', rendu: (l) => l.site?.libelle ?? '—' },
  { cle: 'telephone', libelle: 'Téléphone' },
  { cle: 'actif', libelle: 'État', rendu: (l) => <BadgeActif actif={l.actif !== false} /> },
];

const FILTRES = [
  { nom: 'role_personnel_id', libelle: 'Rôle', source: SOURCE_ROLES },
  { nom: 'service_id', libelle: 'Service', source: SOURCE_SERVICES },
  { nom: 'site_id', libelle: 'Ville', source: SOURCE_SITES },
  {
    nom: 'actif',
    libelle: 'État',
    options: [
      { valeur: 'true', libelle: 'Actif' },
      { valeur: 'false', libelle: 'Inactif' },
    ],
  },
];

export default function Beneficiaires() {
  return (
    <ListePage
      titre="Bénéficiaires"
      ressource="beneficiaires"
      domaine="beneficiaire"
      colonnes={COLONNES}
      filtres={FILTRES}
      champs={CHAMPS}
      similarite
      libelleCreation="Nouveau bénéficiaire"
      preparerFormulaire={(l) => ({
        personnel_id: l.personnel_id ?? null,
        matricule: l.matricule,
        nom: l.nom,
        prenom: l.prenom,
        role_personnel_id: l.role_personnel_id ?? l.role_personnel?.id ?? null,
        service_id: l.service_id ?? l.service?.id ?? null,
        site_id: l.site_id ?? l.site?.id ?? null,
        telephone: l.telephone,
      })}
    />
  );
}
