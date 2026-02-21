<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use App\Models\Animal;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParcController extends Controller
{
    public function index(Request $request)
    {
        // Récupérer les parcs avec leurs statistiques agrégées
        $parcs = Zone::select('parc_naturel')
            ->selectRaw('COUNT(*) as nb_zones')
            ->selectRaw('SUM(superficie_km2) as superficie_totale')
            ->selectRaw('MIN(centre_latitude) as lat_min')
            ->selectRaw('MAX(centre_latitude) as lat_max')
            ->selectRaw('MIN(centre_longitude) as lng_min')
            ->selectRaw('MAX(centre_longitude) as lng_max')
            ->selectRaw('AVG(centre_latitude) as centre_lat')
            ->selectRaw('AVG(centre_longitude) as centre_lng')
            ->groupBy('parc_naturel')
            ->orderBy('parc_naturel')
            ->get();

        // Enrichir avec les données des animaux et stations
        $parcsData = $parcs->map(function ($parc) {
            $zonesIds = Zone::where('parc_naturel', $parc->parc_naturel)->pluck('id');
            
            // Animaux dans ce parc
            $animaux = Animal::whereIn('zone_principale_id', $zonesIds)->get();
            $animauxParEspece = $animaux->groupBy('espece')->map->count();
            
            // Stations
            $stations = Station::whereIn('zone_id', $zonesIds)->get();
            $stationsActives = $stations->where('statut', 'actif')->count();
            
            // Zones du parc
            $zones = Zone::where('parc_naturel', $parc->parc_naturel)->get();
            
            return [
                'nom' => $parc->parc_naturel,
                'superficie_totale' => $parc->superficie_totale,
                'nb_zones' => $parc->nb_zones,
                'centre_lat' => $parc->centre_lat,
                'centre_lng' => $parc->centre_lng,
                'zones' => $zones,
                'animaux' => $animaux,
                'animaux_par_espece' => $animauxParEspece,
                'total_animaux' => $animaux->count(),
                'stations' => $stations,
                'stations_actives' => $stationsActives,
                'total_stations' => $stations->count(),
            ];
        });

        // Statistiques globales
        $stats = [
            'total_parcs' => $parcs->count(),
            'superficie_totale' => $parcs->sum('superficie_totale'),
            'total_animaux' => Animal::count(),
            'total_especes' => Animal::distinct('espece')->count('espece'),
            'total_stations' => Station::count(),
        ];

        // Informations détaillées sur les parcs de Côte d'Ivoire
        $infosParcs = $this->getInfosParcs();

        return view('parcs.index', compact('parcsData', 'stats', 'infosParcs'));
    }

    public function show($parcNom)
    {
        $parcNom = urldecode($parcNom);
        
        $zones = Zone::where('parc_naturel', $parcNom)
            ->withCount(['stations', 'animaux', 'alertes'])
            ->get();

        if ($zones->isEmpty()) {
            abort(404);
        }

        $zonesIds = $zones->pluck('id');

        // Animaux avec leurs dernières positions
        $animaux = Animal::whereIn('zone_principale_id', $zonesIds)
            ->with(['dernierePosition'])
            ->get();

        // Stations avec dernières mesures
        $stations = Station::whereIn('zone_id', $zonesIds)
            ->with(['mesures' => function ($q) {
                $q->latest('date_mesure')->limit(1);
            }])
            ->get();

        $parcData = [
            'nom' => $parcNom,
            'zones' => $zones,
            'superficie_totale' => $zones->sum('superficie_km2'),
            'animaux' => $animaux,
            'stations' => $stations,
            'centre_lat' => $zones->avg('centre_latitude'),
            'centre_lng' => $zones->avg('centre_longitude'),
        ];

        $infosParc = $this->getInfosParcs()[$parcNom] ?? null;

        return view('parcs.show', compact('parcData', 'infosParc'));
    }

    private function getInfosParcs(): array
    {
        return [
            // ========== PARCS NATIONAUX ==========
            'Parc National de Taï' => [
                'nom_complet' => 'Parc National de Taï',
                'creation' => 1972,
                'unesco' => true,
                'superficie_officielle' => 5364,
                'region' => 'Sud-Ouest (Guiglo, Taï)',
                'description' => 'La plus grande forêt tropicale primaire d\'Afrique de l\'Ouest. Classé patrimoine mondial de l\'UNESCO depuis 1982. Abrite une biodiversité exceptionnelle dont des chimpanzés, éléphants de forêt, hippopotames nains et plus de 1000 espèces végétales.',
                'especes_phares' => ['Chimpanzé', 'Éléphant de forêt', 'Hippopotame nain', 'Léopard', 'Pangolin géant'],
                'menaces' => ['Braconnage', 'Déforestation', 'Orpaillage clandestin'],
                'couleur' => 'green',
            ],
            'Parc National de la Comoé' => [
                'nom_complet' => 'Parc National de la Comoé',
                'creation' => 1968,
                'unesco' => true,
                'superficie_officielle' => 11500,
                'region' => 'Nord-Est (Bouna, Kong)',
                'description' => 'Plus grand parc d\'Afrique de l\'Ouest et l\'un des plus vastes du continent. Mosaïque unique de savanes, forêts-galeries et zones humides le long de la rivière Comoé. Patrimoine mondial UNESCO depuis 1983.',
                'especes_phares' => ['Éléphant de savane', 'Lion', 'Hippotrague', 'Buffle', 'Chimpanzé', 'Lycaon'],
                'menaces' => ['Braconnage', 'Feux de brousse', 'Pâturage illégal', 'Orpaillage'],
                'couleur' => 'yellow',
            ],
            'Parc National du Banco' => [
                'nom_complet' => 'Parc National du Banco',
                'creation' => 1953,
                'unesco' => false,
                'superficie_officielle' => 30,
                'region' => 'Abidjan',
                'description' => 'Forêt tropicale urbaine unique au cœur d\'Abidjan. Poumon vert de la métropole, il abrite une faune variée et joue un rôle crucial dans la régulation climatique de la ville. Plus de 600 espèces végétales recensées.',
                'especes_phares' => ['Mone de Campbell', 'Cercopithèque', 'Python royal', 'Calao', 'Touraco'],
                'menaces' => ['Urbanisation', 'Pollution', 'Braconnage', 'Déchets'],
                'couleur' => 'emerald',
            ],
            'Parc National du Mont Sangbé' => [
                'nom_complet' => 'Parc National du Mont Sangbé',
                'creation' => 1976,
                'unesco' => false,
                'superficie_officielle' => 950,
                'region' => 'Ouest (Man, Biankouma)',
                'description' => 'Parc montagneux à l\'ouest de la Côte d\'Ivoire, culminant à 1302m au Mont Sangbé. Paysages spectaculaires de montagnes et forêts denses. Fait partie de la chaîne du Nimba-Tonkoui.',
                'especes_phares' => ['Céphalophe à dos jaune', 'Buffle de forêt', 'Chimpanzé', 'Panthère', 'Colobe'],
                'menaces' => ['Agriculture extensive', 'Braconnage', 'Feux de brousse'],
                'couleur' => 'blue',
            ],
            'Parc National d\'Azagny' => [
                'nom_complet' => 'Parc National d\'Azagny',
                'creation' => 1981,
                'unesco' => false,
                'superficie_officielle' => 190,
                'region' => 'Sud (Grand-Lahou)',
                'description' => 'Situé entre le fleuve Bandama et la lagune Ebrié. Mosaïque de forêts marécageuses, mangroves et forêts denses. Important site pour les éléphants et les buffles de forêt.',
                'especes_phares' => ['Éléphant de forêt', 'Buffle de forêt', 'Sitatunga', 'Crocodile nain', 'Lamantin'],
                'menaces' => ['Braconnage', 'Pêche illégale', 'Agriculture'],
                'couleur' => 'teal',
            ],
            'Parc National de la Marahoué' => [
                'nom_complet' => 'Parc National de la Marahoué',
                'creation' => 1968,
                'unesco' => false,
                'superficie_officielle' => 1000,
                'region' => 'Centre-Ouest (Bouaflé)',
                'description' => 'Forêt semi-décidue le long du fleuve Marahoué. Zone de transition entre forêt et savane. Malheureusement très dégradé par l\'occupation agricole illégale.',
                'especes_phares' => ['Chimpanzé', 'Éléphant', 'Buffle', 'Bongo', 'Céphalophe'],
                'menaces' => ['Occupation agricole', 'Déforestation massive', 'Braconnage'],
                'couleur' => 'lime',
            ],
            'Parc National du Mont Péko' => [
                'nom_complet' => 'Parc National du Mont Péko',
                'creation' => 1968,
                'unesco' => false,
                'superficie_officielle' => 340,
                'region' => 'Ouest (Duékoué)',
                'description' => 'Forêt de montagne culminant à 1010m. Fortement dégradé par les conflits et l\'occupation illégale. Efforts de réhabilitation en cours depuis 2016.',
                'especes_phares' => ['Chimpanzé', 'Éléphant', 'Panthère', 'Céphalophe'],
                'menaces' => ['Occupation illégale', 'Déforestation', 'Conflits fonciers'],
                'couleur' => 'stone',
            ],
            'Parc National des Îles Ehotilé' => [
                'nom_complet' => 'Parc National des Îles Ehotilé',
                'creation' => 1974,
                'unesco' => false,
                'superficie_officielle' => 105,
                'region' => 'Sud-Est (Adiaké, Lagune Aby)',
                'description' => 'Archipel de 6 îles dans la lagune Aby. Site historique et culturel important du peuple Ehotilé, avec des vestiges archéologiques et une biodiversité lagunaire exceptionnelle.',
                'especes_phares' => ['Lamantin', 'Tortue marine', 'Oiseaux migrateurs', 'Crocodile du Nil', 'Loutre à joues blanches'],
                'menaces' => ['Pêche illégale', 'Pollution lagunaire', 'Érosion'],
                'couleur' => 'cyan',
            ],

            // ========== RÉSERVES DE FAUNE ==========
            'Réserve de Faune d\'Abokouamékro' => [
                'nom_complet' => 'Réserve de Faune d\'Abokouamékro',
                'creation' => 1993,
                'unesco' => false,
                'superficie_officielle' => 204,
                'region' => 'Centre (Yamoussoukro)',
                'description' => 'Réserve proche de la capitale politique, créée pour la réintroduction d\'espèces. Programme de conservation et d\'éducation environnementale. Safari photo possible.',
                'especes_phares' => ['Buffle', 'Antilope', 'Phacochère', 'Autruche', 'Girafe (réintroduite)'],
                'menaces' => ['Braconnage', 'Empiètement agricole'],
                'couleur' => 'orange',
            ],
            'Réserve Naturelle Intégrale du Mont Nimba' => [
                'nom_complet' => 'Réserve Naturelle Intégrale du Mont Nimba',
                'creation' => 1944,
                'unesco' => true,
                'superficie_officielle' => 50,
                'region' => 'Ouest (Danané, frontière Guinée/Liberia)',
                'description' => 'Site transfrontalier UNESCO partagé avec la Guinée et le Liberia. Point culminant de Côte d\'Ivoire (1752m). Biodiversité endémique exceptionnelle avec le célèbre crapaud vivipare.',
                'especes_phares' => ['Crapaud vivipare du Nimba', 'Chimpanzé', 'Potamogale', 'Pangolin', 'Micropotamogale'],
                'menaces' => ['Exploitation minière', 'Braconnage transfrontalier', 'Feux'],
                'couleur' => 'purple',
            ],
            'Réserve de Faune du Haut Bandama' => [
                'nom_complet' => 'Réserve de Faune du Haut Bandama',
                'creation' => 1973,
                'unesco' => false,
                'superficie_officielle' => 1230,
                'region' => 'Nord (Korhogo, Boundiali)',
                'description' => 'Grande réserve de savane dans le nord du pays. Forêts-galeries le long du Bandama. Zone importante pour les grands mammifères de savane.',
                'especes_phares' => ['Éléphant', 'Hippotrague', 'Buffle', 'Lion', 'Cobe de Buffon'],
                'menaces' => ['Braconnage', 'Pâturage illégal', 'Feux de brousse'],
                'couleur' => 'amber',
            ],
            'Réserve de Faune du N\'Zo' => [
                'nom_complet' => 'Réserve de Faune du N\'Zo',
                'creation' => 1972,
                'unesco' => false,
                'superficie_officielle' => 950,
                'region' => 'Sud-Ouest (Taï, Guiglo)',
                'description' => 'Corridor écologique crucial entre le Parc de Taï et le Liberia. Forêt dense humide servant de zone tampon. Importante pour la connectivité des populations d\'éléphants.',
                'especes_phares' => ['Éléphant de forêt', 'Chimpanzé', 'Hippopotame nain', 'Céphalophe zébré'],
                'menaces' => ['Braconnage', 'Déforestation', 'Orpaillage'],
                'couleur' => 'green',
            ],

            // ========== FORÊTS CLASSÉES & RÉSERVES SCIENTIFIQUES ==========
            'Forêt Classée du Haut-Sassandra' => [
                'nom_complet' => 'Forêt Classée du Haut-Sassandra',
                'creation' => 1974,
                'unesco' => false,
                'superficie_officielle' => 1024,
                'region' => 'Centre-Ouest (Daloa)',
                'description' => 'Une des dernières grandes forêts du centre-ouest. Forêt semi-décidue riche en biodiversité. Sous forte pression agricole (cacao, café).',
                'especes_phares' => ['Chimpanzé', 'Éléphant', 'Colobe', 'Céphalophe', 'Pangolin'],
                'menaces' => ['Agriculture cacaoyère', 'Déforestation', 'Braconnage'],
                'couleur' => 'rose',
            ],
            'Réserve Scientifique de Lamto' => [
                'nom_complet' => 'Réserve Scientifique de Lamto',
                'creation' => 1962,
                'unesco' => false,
                'superficie_officielle' => 26,
                'region' => 'Centre (Toumodi)',
                'description' => 'Station de recherche écologique de renommée internationale. Savane guinéenne préforestière. Plus de 50 ans de données scientifiques sur les écosystèmes de savane.',
                'especes_phares' => ['Calao terrestre', 'Francolin', 'Agame', 'Nombreux insectes'],
                'menaces' => ['Feux de brousse', 'Pression agricole périphérique'],
                'couleur' => 'indigo',
            ],
            'Forêt des Marais Tanoé-Ehy' => [
                'nom_complet' => 'Forêt des Marais Tanoé-Ehy',
                'creation' => 2008,
                'unesco' => false,
                'superficie_officielle' => 120,
                'region' => 'Sud-Est (Tiapoum, Noé)',
                'description' => 'Dernière forêt des marais d\'Afrique de l\'Ouest. Refuge unique pour des primates extrêmement menacés. Gérée par la communauté locale et des ONG.',
                'especes_phares' => ['Cercopithèque de Roloway', 'Colobe de Miss Waldron', 'Cercopithèque Diana', 'Crocodile nain'],
                'menaces' => ['Braconnage', 'Exploitation forestière', 'Agriculture'],
                'couleur' => 'sky',
            ],
        ];
    }
}
