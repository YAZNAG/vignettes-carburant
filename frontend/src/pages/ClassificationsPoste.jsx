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

export default function ClassificationsPoste() {
  return (
    <ListePage
      titre="Classifications de poste"
      ressource="classifications-poste"
      domaine="classification_poste"
      colonnes={COLONNES}
      filtres={FILTRES}
      champs={CHAMPS}
      libelleCreation="Nouvelle classification"
    />
  );
}
