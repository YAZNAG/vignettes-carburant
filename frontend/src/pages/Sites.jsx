import ListePage, { BadgeActif } from '../components/ListePage';

const CHAMPS = [
  { nom: 'libelle', libelle: 'Ville', requis: true },
  { nom: 'region', libelle: 'Région' },
];

const COLONNES = [
  { cle: 'libelle', libelle: 'Ville', tri: true },
  { cle: 'region', libelle: 'Région', tri: true },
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

export default function Sites() {
  return (
    <ListePage
      titre="Villes"
      ressource="sites"
      domaine="site"
      colonnes={COLONNES}
      filtres={FILTRES}
      champs={CHAMPS}
      libelleCreation="Nouvelle ville"
    />
  );
}
