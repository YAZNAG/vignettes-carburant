import ListePage, { BadgeActif } from '../components/ListePage';

const CHAMPS = [{ nom: 'libelle', libelle: 'Libellé', requis: true, large: true }];

const COLONNES = [
  { cle: 'libelle', libelle: 'Libellé', tri: true },
  { cle: 'actif', libelle: 'État', rendu: (l) => <BadgeActif actif={l.actif !== false} /> },
];

const FILTRES = [
  {
    nom: 'actif',
    libelle: 'État',
    options: [
      { valeur: 'true', libelle: 'Actif' },
      { valeur: 'false', libelle: 'Inactif' },
    ],
  },
];

export default function RolesPersonnel() {
  return (
    <ListePage
      titre="Rôles du personnel"
      ressource="roles-personnel"
      domaine="role_personnel"
      colonnes={COLONNES}
      filtres={FILTRES}
      champs={CHAMPS}
      libelleCreation="Nouveau rôle"
    />
  );
}
