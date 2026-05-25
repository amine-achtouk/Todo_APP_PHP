<?php
session_start();


if (!isset($_SESSION["user_id"])) {
    header("Location: auth/login.php");
    exit();
}

require_once("./config/db.php");

$current_user_id = $_SESSION["user_id"];


if (isset($_POST["add_task"])) {
    $task_title = htmlspecialchars(trim($_POST["task_title"]));

    if (!empty($task_title)) {

        $sql_insert = "INSERT INTO tasks (title, user_id) VALUES (?, ?)";
        $stmt_insert = $cnx->prepare($sql_insert);
        $stmt_insert->execute([$task_title, $current_user_id]);

        header("Location: tasks.php");
        exit();
    }
}


$sql_select = "SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC";
$stmt_select = $cnx->prepare($sql_select);
$stmt_select->execute([$current_user_id]);
$tasks = $stmt_select->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches - Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen py-10 px-4 flex justify-center items-start">

    <div class="bg-white w-full max-w-4xl p-6 md:p-8 rounded-2xl shadow-xl shadow-slate-100/50">
        
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-6 mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Gestion des Tâches (Todo List)</h2>
                <p class="text-sm text-slate-400 mt-1">Gérez vos priorités quotidiennes en un clic</p>
            </div>
            <div class="flex items-center gap-2 bg-slate-50 px-4 py-2 rounded-xl text-sm font-medium">
                <span class="text-slate-500">Bienvenue !</span>
                <a href="auth/logout.php" class="text-red-500 hover:text-red-600 font-semibold transition-colors">
                    Déconnexion
                </a>
            </div>
        </div>

        <form method="POST" action="" class="space-y-3 mb-8">
            <label for="task" class="block text-sm font-semibold text-slate-700">Nouvelle Tâche :</label>
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="task_title" id="task" placeholder="Entrez le titre de la tâche..." required
                    class="flex-1 px-4 py-3 border-2 border-slate-100 rounded-xl outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200 text-sm">
                
                <button type="submit" name="add_task"
                    class="bg-emerald-500 hover:bg-emerald-600 active:scale-[0.98] text-white font-semibold py-3 px-6 rounded-xl shadow-lg shadow-emerald-500/20 transition-all duration-200 text-sm">
                    Ajouter
                </button>
            </div>
        </form>

        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
            <span>Mes Tâches</span>
            <span class="bg-blue-50 text-blue-600 text-xs px-2.5 py-1 rounded-full font-semibold">
                <?php echo count($tasks); ?>
            </span>
        </h3>

        <div class="overflow-x-auto rounded-xl border border-slate-100">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-100">
                        <th class="p-4 text-xs font-semibold text-slate-500 uppercase tracking-wider w-16">ID</th>
                        <th class="p-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tâche</th>
                        <th class="p-4 text-xs font-semibold text-slate-500 uppercase tracking-wider w-32">Statut</th>
                        <th class="p-4 text-xs font-semibold text-slate-500 uppercase tracking-wider w-40">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (!empty($tasks)): ?>
                        <?php foreach ($tasks as $task): ?>
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="p-4 text-sm text-slate-400">#<?php echo $task['id']; ?></td>
                                <td class="p-4 text-sm font-medium text-slate-700"><?php echo htmlspecialchars($task['title']); ?></td>
                                <td class="p-4 text-sm">
                                    <?php if (($task['is_done'] ?? '') == 'completed'): ?>
                                        <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-600 text-xs px-2.5 py-1 rounded-full font-medium">
                                            ✅ Terminée
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-600 text-xs px-2.5 py-1 rounded-full font-medium">
                                            ⏳ En cours
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 text-sm space-x-2">
                                    <a href="modifier.php?id=<?php echo $task['id']; ?>"
                                       class="text-blue-500 hover:text-blue-600 font-semibold hover:underline">
                                        Modifier
                                    </a>
                                    <span class="text-slate-300">|</span>
                                    <a href="supprimer.php?id=<?php echo $task['id']; ?>"
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')"
                                       class="text-red-500 hover:text-red-600 font-semibold hover:underline">
                                        Supprimer
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="p-8 text-center text-sm text-slate-400 bg-slate-50/20">
                                Aucune tâche pour le moment. Commencez par en ajouter une !
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>