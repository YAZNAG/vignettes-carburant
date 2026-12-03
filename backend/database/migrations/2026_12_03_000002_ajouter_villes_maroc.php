<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Référentiel « Villes » (table sites) : ajoute les villes du Maroc avec leur région.
 * Les villes déjà présentes (même libellé, sans tenir compte de la casse) sont conservées.
 */
return new class extends Migration
{
    private const VILLES = [
        'Tanger-Tétouan-Al Hoceïma' => ['Tanger', 'Tétouan', 'Al Hoceïma', 'Larache', 'Ksar El Kébir', 'Asilah', 'Chefchaouen', 'Fnideq', 'M\'diq', 'Martil', 'Ouazzane', 'Imzouren'],
        'Oriental' => ['Oujda', 'Nador', 'Berkane', 'Taourirt', 'Jerada', 'Guercif', 'Driouch', 'Figuig', 'Bouarfa', 'Zaïo', 'Ahfir', 'Saïdia', 'Selouane', 'Al Aroui'],
        'Fès-Meknès' => ['Fès', 'Meknès', 'Taza', 'Sefrou', 'Ifrane', 'Azrou', 'El Hajeb', 'Moulay Yacoub', 'Taounate', 'Boulemane', 'Missour', 'Imouzzer Kandar'],
        'Rabat-Salé-Kénitra' => ['Rabat', 'Salé', 'Kénitra', 'Témara', 'Skhirat', 'Khémisset', 'Tiflet', 'Sidi Kacem', 'Sidi Slimane', 'Sidi Yahya El Gharb', 'Souk El Arbaa', 'Mechra Bel Ksiri'],
        'Béni Mellal-Khénifra' => ['Béni Mellal', 'Khouribga', 'Khénifra', 'Fquih Ben Salah', 'Azilal', 'Kasba Tadla', 'Oued Zem', 'Souk Sebt Oulad Nemma', 'Demnate', 'Boujniba'],
        'Casablanca-Settat' => ['Casablanca', 'Mohammédia', 'El Jadida', 'Settat', 'Berrechid', 'Benslimane', 'Médiouna', 'Nouaceur', 'Sidi Bennour', 'Azemmour', 'Bouskoura', 'Dar Bouazza', 'Had Soualem', 'Ben Ahmed'],
        'Marrakech-Safi' => ['Marrakech', 'Safi', 'Essaouira', 'El Kelâa des Sraghna', 'Youssoufia', 'Chichaoua', 'Ben Guerir', 'Tahannaout', 'Amizmiz', 'Ait Ourir', 'Sidi Bouzid'],
        'Drâa-Tafilalet' => ['Errachidia', 'Ouarzazate', 'Zagora', 'Tinghir', 'Midelt', 'Erfoud', 'Rissani', 'Goulmima', 'Kalaat M\'Gouna', 'Boumalne Dadès'],
        'Souss-Massa' => ['Agadir', 'Inezgane', 'Aït Melloul', 'Dcheira El Jihadia', 'Taroudant', 'Tiznit', 'Tata', 'Biougra', 'Oulad Teima', 'Taliouine', 'Sidi Ifni'],
        'Guelmim-Oued Noun' => ['Guelmim', 'Tan-Tan', 'Assa', 'Bouizakarne'],
        'Laâyoune-Sakia El Hamra' => ['Laâyoune', 'Boujdour', 'Es-Semara', 'Tarfaya', 'El Marsa'],
        'Dakhla-Oued Ed-Dahab' => ['Dakhla', 'Aousserd', 'Bir Gandouz'],
    ];

    public function up(): void
    {
        $existants = DB::table('sites')->pluck('libelle')->map(fn ($v) => mb_strtolower(trim($v)))->all();
        $maintenant = now();
        foreach (self::VILLES as $region => $villes) {
            foreach ($villes as $ville) {
                if (in_array(mb_strtolower($ville), $existants, true)) {
                    DB::table('sites')->whereRaw('lower(libelle) = ?', [mb_strtolower($ville)])
                        ->whereNull('region')->update(['region' => $region]);
                    continue;
                }
                DB::table('sites')->insert([
                    'libelle' => $ville, 'ville' => $ville, 'region' => $region,
                    'actif' => true, 'created_at' => $maintenant, 'updated_at' => $maintenant,
                ]);
                $existants[] = mb_strtolower($ville);
            }
        }
    }

    public function down(): void
    {
        // Données de référence : pas de suppression automatique (des fiches peuvent y être rattachées).
    }
};
