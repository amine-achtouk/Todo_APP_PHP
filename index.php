<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-lg p-10 rounded-2xl shadow-xl shadow-slate-100/50 text-center">
        
        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-50 text-blue-600 rounded-full text-3xl mb-6 animate-bounce">
            👋
        </div>

        <h1 class="text-3xl font-bold text-slate-800 mb-3 tracking-tight">
            Bienvenue dans <span class="text-blue-600">Todo App</span>
        </h1>
        <p class="text-base text-slate-500 max-w-sm mx-auto mb-10">
            Organisez votre travail, gérez vos tâches quotidiennes et restez productif .
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            
            <a href="./auth/login.php" class="w-full sm:w-auto">
                <button class="w-full sm:w-48 bg-blue-600 hover:bg-blue-700 active:scale-[0.98] text-white font-semibold py-3 px-6 rounded-xl shadow-lg shadow-blue-600/20 transition-all duration-200">
                    Connexion
                </button>
            </a>

            <a href="./auth/register.php" class="w-full sm:w-auto">
                <button class="w-full sm:w-48 bg-slate-100 hover:bg-slate-200 active:scale-[0.98] text-slate-700 font-semibold py-3 px-6 rounded-xl transition-all duration-200">
                    Inscription
                </button>
            </a>

        </div>

        <div class="mt-12 text-xs text-slate-400">
            &copy; 2026 Todo App. Tous droits réservés.
        </div>

    </div>

</body>
</html>