<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/*
 * Scans de DÉMONSTRATION (fictifs) pour le tableau de bord.
 * À lancer APRÈS QrPlatformSeeder :
 *   php artisan db:seed --class=DemoScansSeeder
 * Les scans sont insérés dans l'ordre chronologique, un par un, pour que le
 * trigger du quota (trg_scan_apres_insert) mette à jour les compteurs.
 */
class DemoScansSeeder extends Seeder
{
    // [pays, ville, poids, premier octet de l'IP fictive]
    private const LIEUX = [
        ['Bénin', 'Cotonou', 18, 41],
        ['Bénin', 'Abomey-Calavi', 8, 41],
        ['Bénin', 'Porto-Novo', 8, 41],
        ['Bénin', 'Parakou', 6, 41],
        ['Togo', 'Lomé', 12, 154],
        ['Nigeria', 'Lagos', 12, 105],
        ['Côte d\'Ivoire', 'Abidjan', 10, 197],
        ['France', 'Paris', 10, 90],
        ['Ghana', 'Accra', 6, 154],
        ['Sénégal', 'Dakar', 5, 41],
        ['Cameroun', 'Douala', 5, 105],
    ];

    public function run(): void
    {
        $qrs = DB::table('qr_codes')->get(['id', 'nb_scans_max', 'nb_scans_actuel']);

        if ($qrs->isEmpty()) {
            $this->command->error('Aucun QR code : lance d\'abord QrPlatformSeeder.');
            return;
        }
        if (DB::table('scans')->count() > 20) {
            $this->command->warn('Des scans de démonstration existent déjà : rien à faire.');
            return;
        }

        mt_srand(2026); // résultat reproductible

        // 1. Générer les scans de chaque QR
        $rows = [];
        foreach ($qrs as $qr) {
            $volume = $qr->nb_scans_max == 0 ? 90 : ($qr->nb_scans_max >= 50 ? 60 : 12);
            for ($i = 0; $i < $volume; $i++) {
                $rows[] = ['qr_id' => $qr->id] + $this->scan();
            }
        }

        // 2. Ordre chronologique, pour que le quota se remplisse dans le bon ordre
        usort($rows, fn ($a, $b) => $a['scanned_at'] <=> $b['scanned_at']);

        // 3. Insertion : un scan est bloqué si le quota du QR est déjà atteint
        $max  = $qrs->pluck('nb_scans_max', 'id');
        $used = $qrs->pluck('nb_scans_actuel', 'id')->all();

        foreach ($rows as $row) {
            $id = $row['qr_id'];
            $row['bloque'] = $max[$id] > 0 && $used[$id] >= $max[$id];
            if (! $row['bloque']) {
                $used[$id]++;
            }
            DB::table('scans')->insert($row);
        }

        $this->command->info(count($rows) . ' scans de démonstration créés.');
    }

    private function scan(): array
    {
        $d = now()->subDays(mt_rand(0, 29))
            ->setTime(mt_rand(8, 22), mt_rand(0, 59), mt_rand(0, 59));
        if ($d->greaterThan(now())) {
            $d = $d->subDay();
        }

        [$pays, $ville, , $octet] = $this->lieu();
        $inconnu = mt_rand(1, 100) <= 5; // 5 % de scans non géolocalisés

        return [
            'scanned_at' => $d->format('Y-m-d H:i:s'),
            'ip_address' => sprintf('%d.%d.%d.%d', $octet, mt_rand(0, 255), mt_rand(0, 255), mt_rand(1, 254)),
            'country'    => $inconnu ? null : $pays,
            'city'       => $inconnu ? null : $ville,
        ];
    }

    private function lieu(): array
    {
        $total = array_sum(array_column(self::LIEUX, 2));
        $tirage = mt_rand(1, $total);
        foreach (self::LIEUX as $lieu) {
            $tirage -= $lieu[2];
            if ($tirage <= 0) {
                return $lieu;
            }
        }
        return self::LIEUX[0];
    }
}