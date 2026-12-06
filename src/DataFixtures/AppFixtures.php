<?php

namespace App\DataFixtures;

use App\Entity\Avion;
use App\Entity\Compagnie;
use App\Entity\Passager;
use App\Entity\Passeport;
use App\Entity\Reservation;
use App\Entity\Vol;
use App\Enum\StatutAvion;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 3 compagnies
        $compagnies = [];
        foreach ([['Tunisair', 'TU', 'Tunisie'], ['Nouvelair', 'BJ', 'Tunisie'], ['Air France', 'AF', 'France']] as [$nom, $iata, $pays]) {
            $c = (new Compagnie())->setNom($nom)->setCodeIata($iata)->setPays($pays);
            $manager->persist($c);
            $compagnies[] = $c;
        }

        // 6 avions : un en maintenance et un hors service pour tester la règle R1
        $avions = [];
        foreach ([
            [0, 'TS-IOA', 'Airbus A320', 180, StatutAvion::Actif],
            [0, 'TS-IMB', 'Airbus A319', 144, StatutAvion::Actif],
            [1, 'TS-NVA', 'Airbus A320', 174, StatutAvion::Actif],
            [1, 'TS-NVB', 'Airbus A321', 220, StatutAvion::Maintenance],
            [2, 'F-GKXA', 'Airbus A320', 178, StatutAvion::Actif],
            [2, 'F-HBNA', 'Airbus A220', 148, StatutAvion::HorsService],
        ] as [$ci, $immat, $modele, $capacite, $statut]) {
            $a = (new Avion())->setCompagnie($compagnies[$ci])->setImmatriculation($immat)
                ->setModele($modele)->setCapacite($capacite)->setStatut($statut);
            $manager->persist($a);
            $avions[] = $a;
        }

        // 8 vols (avions actifs uniquement, compagnie = celle de l'avion, dates futures)
        $vols = [];
        foreach ([
            ['TU712', 0, 'Paris Orly', '+2 days 08:30'],
            ['TU714', 1, 'Lyon', '+2 days 14:15'],
            ['BJ301', 2, 'Marseille', '+3 days 06:45'],
            ['AF1234', 4, 'Paris CDG', '+3 days 11:00'],
            ['TU820', 0, 'Rome', '+4 days 09:20'],
            ['BJ455', 2, 'Istanbul', '+5 days 16:40'],
            ['AF1235', 4, 'Marseille', '+6 days 07:30'],
            ['TU903', 1, 'Francfort', '+7 days 13:10'],
        ] as [$numero, $ai, $destination, $quand]) {
            $v = (new Vol())->setNumeroVol($numero)->setAvion($avions[$ai])
                ->setCompagnie($avions[$ai]->getCompagnie())
                ->setDestination($destination)->setDateDepart(new \DateTimeImmutable($quand));
            $manager->persist($v);
            $vols[] = $v;
        }

        // 10 passagers, chacun avec son passeport (cascade persist)
        $passagers = [];
        foreach ([
            ['Ali', 'Ben Salah'], ['Amira', 'Trabelsi'], ['Mohamed', 'Gharbi'], ['Sarra', 'Jlassi'], ['Youssef', 'Mejri'],
            ['Ines', 'Bouazizi'], ['Karim', 'Chaabane'], ['Nour', 'Hamdi'], ['Hichem', 'Ayari'], ['Lina', 'Dridi'],
        ] as $i => [$prenom, $nom]) {
            $passeport = (new Passeport())->setNumero(sprintf('TN%07d', 1204500 + $i))
                ->setPaysEmission('Tunisie')->setDateExpiration(new \DateTimeImmutable('+3 years'));
            $p = (new Passager())->setPrenom($prenom)->setNom($nom)
                ->setEmail(strtolower($prenom) . '.' . strtolower(str_replace(' ', '', $nom)) . '@example.com')
                ->setTelephone('+21698' . sprintf('%06d', 100000 + $i))
                ->setPasseport($passeport);
            $manager->persist($p);
            $passagers[] = $p;
        }

        // 15 réservations : 3 passagers sur chacun des 5 premiers vols
        foreach (array_slice($vols, 0, 5) as $f => $vol) {
            for ($k = 0; $k < 3; $k++) {
                $manager->persist(
                    (new Reservation())->setVol($vol)->setPassager($passagers[($f + $k) % 10])->setSiege(1 + $k * 4 + $f)
                );
            }
        }

        $manager->flush();
    }
}
