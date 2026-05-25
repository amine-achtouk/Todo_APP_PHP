<?php
require_once("../config/db.php");


if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql0 = "SELECT * FROM users WHERE email = ?";
    $t = $cnx->prepare($sql0);
    $t->execute([$email]);
    $exist = $t->fetch(PDO::FETCH_ASSOC);

    if($exist){
        echo("Email déjà utilisé");
    }else{
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql1 = "INSERT INTO users ( username, email, password ) VALUES (?, ?, ?)";
        $t = $cnx->prepare($sql1);
        $t->execute([$username, $email, $hash]);
        header("Location ../tasks.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-xl shadow-slate-100/50">
        
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-slate-800">Créer un compte</h2>
            <p class="text-sm text-slate-400 mt-2">Rejoignez-nous pour gérer vos tâches efficacement</p>
        </div>

        <form method="POST" class="space-y-5">
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Username (Unique Name)</label>
                <input type="text" name="username" placeholder="Ex: amine_01" required
                    class="w-full px-4 py-3 border-2 border-slate-100 rounded-xl outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" placeholder="Ex: exemple@mail.com" required
                    class="w-full px-4 py-3 border-2 border-slate-100 rounded-xl outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Mot de passe</label>
                <input type="password" name="password" placeholder="••••••••" required
                    class="w-full px-4 py-3 border-2 border-slate-100 rounded-xl outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200">
            </div>

            <button type="submit" name="Register" 
                class="w-full bg-emerald-500 hover:bg-emerald-600 active:scale-[0.98] text-white font-semibold py-3 px-4 rounded-xl shadow-lg shadow-emerald-500/20 transition-all duration-200 mt-2">
                S'inscrire
            </button>
        </form>

        <div class="text-center mt-6 border-t border-slate-100 pt-5">
            <p class="text-sm text-slate-500">
                J'ai déjà un compte ? 
                <a href="login.php" class="text-blue-500 font-semibold hover:underline ml-1">Se connecter</a>
            </p>
        </div>

    </div>

</body>
</html>