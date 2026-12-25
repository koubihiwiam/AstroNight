<?php
session_start();
require __DIR__ . '/../config/database.php';
require __DIR__ . '/_validation.php';

$errors = [];
$old = [
    'titre' => '', 'description' => '', 'date_seance' => '',
    'capacite' => '', 'prix' => '', 'niveau' => 'debutant', 'age_minimum' => '0',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupération et nettoyage
    foreach (array_keys($old) as $champ) {
        $old[$champ] = trim($_POST[$champ] ?? '');
    }

    // 2. Validation
    $errors = validerSeance($old);

    // 3. Insertion si aucune erreur
    if (empty($errors)) {
        $sql = 'INSERT INTO seances (titre, description, date_seance, capacite, prix, niveau, age_minimum)
                VALUES (:titre, :description, :date_seance, :capacite, :prix, :niveau, :age_minimum)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'       => $old['titre'],
            ':description' => $old['description'],
            ':date_seance' => date('Y-m-d H:i:s', strtotime($old['date_seance'])),
            ':capacite'    => (int) $old['capacite'],
            ':prix'        => (float) $old['prix'],
            ':niveau'      => $old['niveau'],
            ':age_minimum' => (int) $old['age_minimum'],
        ]);

        $_SESSION['flash'] = 'La séance a été ajoutée avec succès.';
        header('Location: index.php');
        exit;
    }
}

$libelleBouton = 'Enregistrer';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une séance - AstroNight</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-950 text-white">

    <main class="max-w-3xl mx-auto px-5 py-12">

        <!-- Navigation -->
        <a href="index.php"
           class="inline-flex items-center gap-2 text-sm text-indigo-400 hover:text-indigo-300 transition mb-8">
            <span>←</span>
            Retour aux séances
        </a>

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-11 h-11 rounded-xl bg-indigo-500/10 flex items-center justify-center text-indigo-400 text-xl">
                    ✦
                </div>
                <span class="text-sm font-medium text-indigo-400">ASTRONIGHT</span>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold tracking-tight">
                Ajouter une séance
            </h1>

            <p class="text-slate-400 mt-3">
                Créez une nouvelle séance et renseignez ses informations.
            </p>
        </div>

        <!-- Formulaire -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-xl overflow-hidden">

            <div class="px-6 md:px-8 py-5 border-b border-slate-800">
                <h2 class="font-semibold text-lg">Informations de la séance</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Tous les champs nécessaires à la création.
                </p>
            </div>

            <div class="p-6 md:p-8">

                <style>
                    .session-form {
                        display: flex;
                        flex-direction: column;
                        gap: 22px;
                    }

                    .session-form label {
                        display: block;
                        color: #e2e8f0;
                        font-size: 14px;
                        font-weight: 500;
                        margin-bottom: 9px;
                    }

                    .session-form input:not([type="submit"]):not([type="checkbox"]):not([type="radio"]),
                    .session-form textarea,
                    .session-form select {
                        display: block;
                        width: 100%;
                        min-height: 48px;
                        padding: 12px 15px;
                        background-color: #0f172a;
                        color: #f8fafc;
                        border: 1px solid #334155;
                        border-radius: 10px;
                        font-size: 14px;
                        outline: none;
                        transition: border-color .2s, box-shadow .2s;
                    }

                    .session-form input:focus,
                    .session-form textarea:focus,
                    .session-form select:focus {
                        border-color: #818cf8;
                        box-shadow: 0 0 0 3px rgba(99, 102, 241, .15);
                    }

                    .session-form textarea {
                        min-height: 120px;
                        resize: vertical;
                    }

                    .session-form input::placeholder,
                    .session-form textarea::placeholder {
                        color: #64748b;
                    }

                    .session-form input[type="date"],
                    .session-form input[type="datetime-local"] {
                        color-scheme: dark;
                    }

                    .session-form select option {
                        background: #0f172a;
                        color: white;
                    }

                    .session-form input[type="submit"],
                    .session-form button[type="submit"] {
                        width: 100%;
                        min-height: 48px;
                        padding: 12px 20px;
                        background: #4f46e5;
                        color: white;
                        font-size: 14px;
                        font-weight: 600;
                        border-radius: 10px;
                        border: none;
                        cursor: pointer;
                        transition: background .2s;
                    }

                    .session-form input[type="submit"]:hover,
                    .session-form button[type="submit"]:hover {
                        background: #4338ca;
                    }

                    .session-form input[type="checkbox"],
                    .session-form input[type="radio"] {
                        accent-color: #6366f1;
                    }

                    .session-form .error,
                    .session-form .erreur {
                        color: #f87171;
                        font-size: 13px;
                        margin-top: 6px;
                    }

                    .session-form ul {
                        color: #fca5a5;
                        font-size: 13px;
                        margin-top: 8px;
                        list-style: disc;
                        padding-left: 20px;
                    }

                    @media (min-width: 640px) {
                        .session-form input[type="submit"],
                        .session-form button[type="submit"] {
                            width: auto;
                            min-width: 180px;
                        }
                    }
                </style>

                <div class="session-form">
                    <?php require __DIR__ . '/_form.php'; ?>
                </div>

            </div>
        </div>

        <p class="text-center text-xs text-slate-600 mt-6">
            AstroNight · Gestion des séances astronomiques
        </p>

    </main>

</body>
</html>
