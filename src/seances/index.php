<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header('location: login.php');
    exit;
}


require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT * FROM seances ORDER BY date_seance ASC');
$seances = $stmt->fetchAll();

// Message flash
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Séances - AstroNight</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
    

    <div class="max-w-6xl mx-auto px-6 py-12">

        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-white">Séances</h1>
                <p class="text-slate-400 mt-2">Gérez vos séances astronomiques.</p>
            </div>

            <a href="create.php"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg font-medium transition">
                + Ajouter une séance
            </a>
            <a href="login.php" class="inline-block bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-lg transition duration-200 shadow-md">deconnecter</a>
        </div>

        <?php if ($flash): ?>
            <p class="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg mb-6">
                <?= htmlspecialchars($flash) ?>
            </p>
        <?php endif; ?>

        <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-xl">

            <?php if (empty($seances)): ?>

                <div class="text-center py-16">
                    <p class="text-slate-400 text-lg">Aucune séance pour le moment.</p>
                    <a href="create.php" class="text-indigo-400 hover:text-indigo-300 mt-4 inline-block">
                        Ajouter votre première séance
                    </a>
                </div>

            <?php else: ?>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-800 text-slate-300 text-sm uppercase">
                            <tr>
                                <th class="px-6 py-4">Titre</th>
                                <th class="px-6 py-4">Date</th>
                                <th class="px-6 py-4">Capacité</th>
                                <th class="px-6 py-4">Prix</th>
                                <th class="px-6 py-4">Niveau</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            <?php foreach ($seances as $s): ?>
                                <tr class="hover:bg-slate-800/50 transition">

                                    <td class="px-6 py-4 font-medium text-white">
                                        <?= htmlspecialchars($s['titre']) ?>
                                    </td>

                                    <td class="px-6 py-4 text-slate-300">
                                        <?= htmlspecialchars($s['date_seance']) ?>
                                    </td>

                                    <td class="px-6 py-4 text-slate-300">
                                        <?= (int) $s['capacite'] ?>
                                    </td>

                                    <td class="px-6 py-4 text-indigo-400 font-semibold">
                                        <?= number_format($s['prix'], 2) ?> DH
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="bg-indigo-500/10 text-indigo-400 px-3 py-1 rounded-full text-sm">
                                            <?= htmlspecialchars($s['niveau']) ?>
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <a href="edit.php?id=<?= (int) $s['id'] ?>"
                                           class="text-blue-400 hover:text-blue-300 font-medium transition">
                                            Modifier
                                        </a>
                                    </td>

                                </tr>
                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>

    </div>

</body>
</html>
