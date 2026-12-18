<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});


// T1 + T2 : Route de réservation avec validations R1 et R2
Flight::route('POST /reserver', function () {

    $pdo = Database::connexion();

    $donnees = Flight::request()->data->getData();

    $client = trim((string) ($donnees['client'] ?? ''));
    $menu = trim((string) ($donnees['menu'] ?? ''));
    $couvertsTexte = trim((string) ($donnees['couverts'] ?? ''));
    $dateDebut = trim((string) ($donnees['date_debut'] ?? ''));
    $dateFin = trim((string) ($donnees['date_fin'] ?? ''));
    $dateJour = $donnees['date_jour'] ?? '2026-03-02';

    $message = null;
    $type = 'erreur';

    // R1 : Vérification des informations
    $couverts = filter_var($couvertsTexte, FILTER_VALIDATE_INT);

    $stmtMenu = $pdo->prepare(
        'SELECT COUNT(*) FROM menus WHERE code = :menu'
    );
    $stmtMenu->execute([':menu' => $menu]);
    $menuExiste = (int) $stmtMenu->fetchColumn() > 0;

    if (
        $client === ''
        || mb_strlen($client) > 40
        || $couverts === false
        || $couverts < 1
        || $couverts > 50
        || !$menuExiste
    ) {
        $message = 'R1 : Informations de réservation invalides.';
    }

    // R2 : Vérification des dates
    if ($message === null) {

        $debut = DateTimeImmutable::createFromFormat('!Y-m-d', $dateDebut);
        $erreursDebut = DateTimeImmutable::getLastErrors();

        $fin = DateTimeImmutable::createFromFormat('!Y-m-d', $dateFin);
        $erreursFin = DateTimeImmutable::getLastErrors();

        $debutValide = $debut !== false
            && $debut->format('Y-m-d') === $dateDebut
            && ($erreursDebut === false
                || ($erreursDebut['warning_count'] === 0
                    && $erreursDebut['error_count'] === 0));

        $finValide = $fin !== false
            && $fin->format('Y-m-d') === $dateFin
            && ($erreursFin === false
                || ($erreursFin['warning_count'] === 0
                    && $erreursFin['error_count'] === 0));

        if (!$debutValide || !$finValide) {
            $message = 'R2 : Format ou valeur des dates invalide.';
        } elseif ($fin < $debut) {
            $message = 'R2 : La date de fin doit être supérieure ou égale à la date de début.';
        } else {
            $nombreJours = (int) $debut->diff($fin)->days + 1;

            if ($nombreJours > 5) {
                $message = 'R2 : Une réservation ne peut pas dépasser 5 jours.';
            }
        }
    }

    // R3 : La réservation doit commencer au moins 2 jours après la date du jour.
    if ($message === null) {
    $jour = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $dateJour);
    $erreursJour = DateTimeImmutable::getLastErrors();

    $jourValide = $jour !== false
        && $jour->format('Y-m-d') === $dateJour
        && ($erreursJour === false
            || ($erreursJour['warning_count'] === 0
                && $erreursJour['error_count'] === 0));

    if (!$jourValide) {
        $message = 'R3 : La date du jour est invalide.';
    } else {
        $dateMinimum = $jour->modify('+2 days');

        if ($debut < $dateMinimum) {
            $message = 'R3 : La réservation doit commencer au moins 2 jours après la date du jour.';
        }
    }
}

    // R4 : La capacité maximale est de 120 couverts par jour.
if ($message === null) {
    $dateControle = $debut;

    while ($dateControle <= $fin) {
        $jourControle = $dateControle->format('Y-m-d');

        $stmtCapacite = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
             AND date_debut <= :jour
             AND date_fin >= :jour"
        );

        $stmtCapacite->execute([
            ':jour' => $jourControle
        ]);

        $couvertsExistants = (int) $stmtCapacite->fetchColumn();
        $totalCouverts = $couvertsExistants + $couverts;

        if ($totalCouverts > 120) {
            $message = 'R4 : La capacité maximale de 120 couverts est dépassée pour le ' . $jourControle . '.';
            break;
        }

        $dateControle = $dateControle->modify('+1 day');
    }
}

    // Enregistrement uniquement si R1 et R2 sont respectées
    if ($message === null) {

        $stmt = $pdo->prepare(
            "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
            VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_jour)"
        );

        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':date_debut' => $dateDebut,
            ':date_fin' => $dateFin,
            ':date_jour' => $dateJour
        ]);

        $message = 'Réservation enregistrée avec succès !';
        $type = 'succes';
    }

    // Réaffichage de la page
    Flight::render('accueil', [
        'reservations' => $pdo->query(
            'SELECT * FROM reservations ORDER BY date_debut, id'
        )->fetchAll(),

        'menus' => $pdo->query(
            'SELECT code, libelle, prix FROM menus ORDER BY prix'
        )->fetchAll(),

        'message' => $message,
        'type' => $type,
        'saisie' => $donnees,
        'dateJour' => $dateJour
    ]);
});


Flight::start();
