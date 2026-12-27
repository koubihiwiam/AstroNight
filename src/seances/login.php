<?php 
require __DIR__ . '/../config/database.php';
session_start();



if( $_SERVER['REQUEST_METHOD'] === 'POST'){

    $email = $_POST['email'];
    $password = $_POST['password'];  
    $error ='';


    $sql = 'SELECT * FROM users WHERE email = :email; ';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if($user && password_verify($password , $user['password'])){
    $_SESSION['user_id'] = $user['user_id'];
    header('Location: index.php');
    exit;
    }
    $error = "password invalid !! ";
    
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden grid md:grid-cols-2">

        <!-- Left side -->
        <div class="hidden md:flex flex-col justify-between bg-indigo-600 p-12 text-white">
            <div>
                <h1 class="text-3xl font-bold">Welcome Back!</h1>
                <p class="mt-4 text-indigo-100 leading-relaxed">
                    Connectez-vous à votre compte pour accéder à votre espace personnel.
                </p>
            </div>

            <div class="flex justify-center my-10">
                <div class="w-48 h-48 rounded-full bg-indigo-500 flex items-center justify-center"></div>
            </div>

            <p class="text-sm text-indigo-200">
                © 2026 - All rights reserved.
            </p>
        </div>

        <!-- Right side -->
        <div class="p-8 sm:p-12 flex flex-col justify-center">

            <div class="mb-8">
                <h2 class="text-3xl font-bold text-slate-800">
                    Sign In
                </h2>
                <p class="text-slate-500 mt-2">
                    Entrez vos informations pour continuer.
                </p>
            </div>

            <form action="" method="POST" class="space-y-5">
                <p class="text-red-600 text-sm text-center font-medium"><?= $error ?? "" ?></p>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                        Adresse email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    >
                </div>

                <!-- Password -->
                <div>
                    <div class="flex justify-between mb-2">
                        <label for="password" class="text-sm font-medium text-slate-700">
                            Mot de passe
                        </label>

                        <a href="#" class="text-sm text-indigo-600 hover:underline">
                            Mot de passe oublié ?
                        </a>
                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-slate-300 outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                    >
                </div>

                <!-- Submit -->
                <button
                    type="submit"
                    class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-md shadow-indigo-200"
                >
                    Se connecter
                </button>

            </form>

            <p class="text-center text-sm text-slate-500 mt-8">
                Vous n'avez pas de compte ?
                <a href="register.php" class="text-indigo-600 font-semibold hover:underline">
                    Créer un compte
                </a>
            </p>

        </div>
    </div>

</body>
</html>
