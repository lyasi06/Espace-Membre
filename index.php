
<?php
session_start();
require_once __DIR__ . "/php/connections.php";

$isLoggedIn = isset($_SESSION['user_id']);

// Les formations
$formations = [
    1 => "Développement web",
    2 => "Design graphique",
    3 => "Data",
    4 => "Cybersécurité"
];

$formation = $formations[$_SESSION['formation_id'] ?? 0] ?? "Non définie";

// Historique des connexions
$history = [];
$historyCount = 0;

if ($isLoggedIn) {
    $userId = $_SESSION['user_id'];

    $historySql = "SELECT historique FROM Connexion
                   WHERE user_id = ?
                   ORDER BY historique DESC";

    $historyStmt = $conn->prepare($historySql);
    $historyStmt->bind_param("i", $userId);
    $historyStmt->execute();

    $historyResult = $historyStmt->get_result();

    while ($row = $historyResult->fetch_assoc()) {
        $history[] = $row;
    }

    $historyCount = count($history);
    $historyStmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Membre</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">

<!-- NAVBAR -->
<nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

        <a href="#" onclick="showPage('home')"
           class="text-2xl font-bold text-indigo-600">
            Espace Membre
        </a>

        <div class="flex items-center gap-3 text-sm font-semibold">

            <button onclick="showPage('home')"
                class="px-5 py-3 rounded-lg hover:bg-indigo-600 hover:text-white transition">
                Accueil
            </button>

            <button onclick="showPage('login')"
                class="px-5 py-3 rounded-lg hover:bg-indigo-600 hover:text-white transition">
                Connexion
            </button>

            <button onclick="showPage('register')"
                class="px-5 py-3 rounded-lg hover:bg-indigo-600 hover:text-white transition">
                Inscription
            </button>

            <?php if ($isLoggedIn): ?>

                <button onclick="showPage('profile')"
                    class="px-5 py-3 rounded-lg hover:bg-indigo-600 hover:text-white transition">
                    Mon Profil
                </button>

                <button onclick="window.location.href='php/deconexion.php'"
                    class="px-5 py-3 rounded-lg text-red-600 hover:bg-red-600 hover:text-white transition">
                    Déconnexion
                </button>

            <?php endif; ?>

        </div>
    </div>
</nav>


<!-- ACCUEIL -->
<section id="home" class="page">

    <main class="max-w-7xl mx-auto px-6 py-20">

        <div class="grid md:grid-cols-2 gap-16 items-center">

            <div>
                <span class="text-indigo-600 font-bold uppercase tracking-widest text-sm">
                    Bienvenue dans votre espace
                </span>

                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mt-5">
                    Apprenez.<br>
                    Progressez.<br>
                    <span class="text-indigo-600">Connectez-vous.</span>
                </h1>

                <p class="text-slate-500 text-lg leading-8 mt-6">
                    Gérez votre compte personnel, consultez votre formation
                    et retrouvez facilement votre historique de connexions.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">

                    <button onclick="showPage('register')"
                        class="bg-indigo-600 text-white px-7 py-3.5 rounded-xl font-semibold hover:bg-indigo-700">
                        Créer un compte →
                    </button>

                    <button onclick="showPage('login')"
                        class="border border-slate-300 px-7 py-3.5 rounded-xl font-semibold hover:bg-slate-100">
                        Se connecter
                    </button>

                </div>
            </div>

            <div class="bg-gradient-to-br from-indigo-500 to-violet-700 rounded-3xl p-8 min-h-96 flex items-center">

                <div class="bg-white rounded-2xl shadow-2xl p-8 w-full">

                    <p class="text-slate-400 text-sm font-semibold">
                        ESPACE PERSONNEL
                    </p>

                    <h2 class="text-2xl font-bold mt-3">Bienvenue 👋</h2>

                    <p class="text-slate-500 mt-2">
                        Votre parcours commence ici.
                    </p>

                    <div class="mt-8 flex items-center gap-3">

                        <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center font-bold">
                            EM
                        </div>

                        <div>
                            <p class="font-bold">Espace membre</p>
                            <p class="text-sm text-slate-400">Compte personnel</p>
                        </div>

                    </div>

                    <div class="mt-8 bg-slate-100 rounded-xl p-4">
                        <p class="text-sm text-slate-500">Votre formation</p>
                        <p class="font-bold mt-1">Développement web</p>

                        <div class="w-full bg-slate-200 h-2 rounded-full mt-4">
                            <div class="bg-indigo-600 h-2 w-3/4 rounded-full"></div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </main>

    <section class="max-w-7xl mx-auto px-6 py-16">

        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold">
                Votre espace, en toute simplicité
            </h2>

            <p class="text-slate-500 mt-3">
                Découvrez les fonctionnalités de votre espace membre.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-7">

            <div class="bg-white p-8 rounded-2xl border border-slate-200">
                <div class="text-3xl mb-5">👤</div>
                <h3 class="font-bold text-xl">Compte personnel</h3>
                <p class="text-slate-500 mt-3 leading-7">
                    Créez et gérez vos informations personnelles.
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl border border-slate-200">
                <div class="text-3xl mb-5">🎓</div>
                <h3 class="font-bold text-xl">Votre formation</h3>
                <p class="text-slate-500 mt-3 leading-7">
                    Consultez votre formation.
                </p>
            </div>

            <div class="bg-white p-8 rounded-2xl border border-slate-200">
                <div class="text-3xl mb-5">🕒</div>
                <h3 class="font-bold text-xl">Historique</h3>
                <p class="text-slate-500 mt-3 leading-7">
                    Consultez vos connexions.
                </p>
            </div>

        </div>
    </section>

</section>


<!-- INSCRIPTION -->
<section id="register" class="page hidden">

    <main class="max-w-2xl mx-auto px-5 py-12">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 md:p-10">

            <div class="text-center mb-8">
                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl mx-auto flex items-center justify-center text-2xl">
                    👤
                </div>

                <h1 class="text-3xl font-bold mt-5">Créer un compte</h1>

                <p class="text-slate-500 mt-2">
                    Remplissez le formulaire pour rejoindre notre espace membre.
                </p>
            </div>

            <form action="/php/registre.php" method="POST">

                <div class="grid md:grid-cols-2 gap-5">

                    <div>
                        <label class="block font-semibold text-sm mb-2">Nom</label>
                        <input type="text" name="nom" required placeholder="Votre nom"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block font-semibold text-sm mb-2">Prénom</label>
                        <input type="text" name="prenom" required placeholder="Votre prénom"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                </div>

                <div class="mt-5">
                    <label class="block font-semibold text-sm mb-2">Adresse e-mail</label>
                    <input type="email" name="email" required placeholder="exemple@email.com"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="grid md:grid-cols-2 gap-5 mt-5">

                    <div>
                        <label class="block font-semibold text-sm mb-2">Mot de passe</label>
                        <input type="password" name="password" minlength="8" required placeholder="Minimum 8 caractères"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block font-semibold text-sm mb-2">Confirmer le mot de passe</label>
                        <input type="password" name="confirm_password" minlength="8" required placeholder="Répéter le mot de passe"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                </div>

                <div class="mt-5">
                    <label class="block font-semibold text-sm mb-2">Formation</label>

                    <select name="formation_id" required
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-white outline-none focus:ring-2 focus:ring-indigo-500">

                        <option value="">Choisir une formation</option>
                        <option value="1">Développement web</option>
                        <option value="2">Design graphique</option>
                        <option value="3">Data</option>
                        <option value="4">Cybersécurité</option>

                    </select>
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-bold py-3.5 rounded-xl mt-8 hover:bg-indigo-700">
                    Créer mon compte →
                </button>

            </form>

            <p class="text-center text-slate-500 text-sm mt-7">
                Vous avez déjà un compte ?
                <button onclick="showPage('login')" class="text-indigo-600 font-bold">
                    Connectez-vous
                </button>
            </p>

        </div>
    </main>

</section>


<!-- CONNEXION -->
<section id="login" class="page hidden">

    <main class="max-w-md mx-auto px-5 py-20">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">

            <div class="text-center mb-8">

                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl mx-auto flex items-center justify-center text-2xl">
                    🔐
                </div>

                <h1 class="text-3xl font-bold mt-5">Bienvenue !</h1>

                <p class="text-slate-500 mt-2">
                    Connectez-vous à votre espace membre.
                </p>

            </div>

            <form action="php/login.php" method="POST">

                <div class="mb-5">
                    <label class="block font-semibold text-sm mb-2">
                        Adresse e-mail
                    </label>

                    <input type="email" name="email" required placeholder="exemple@email.com"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div class="mb-6">
                    <label class="block font-semibold text-sm mb-2">
                        Mot de passe
                    </label>

                    <input type="password" name="password" required placeholder="Votre mot de passe"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <button type="submit"
                    class="w-full bg-indigo-600 text-white font-bold py-3.5 rounded-xl hover:bg-indigo-700">
                    Se connecter →
                </button>

            </form>

            <p class="text-center text-slate-500 text-sm mt-7">
                Vous n'avez pas de compte ?
                <button onclick="showPage('register')" class="text-indigo-600 font-bold">
                    Inscrivez-vous
                </button>
            </p>

        </div>
    </main>

</section>


<!-- PROFIL -->
<?php if ($isLoggedIn): ?>

<section id="profile" class="page hidden">

    <main class="max-w-7xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h1 class="text-3xl font-bold">
                Bonjour, <?= htmlspecialchars($_SESSION['prenom']) ?> 👋
            </h1>

            <p class="text-slate-500 mt-2">
                Bienvenue dans votre espace personnel.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <p class="text-slate-500 text-sm">Votre formation</p>

                <h2 class="text-xl font-bold mt-3">
                    <?= htmlspecialchars($formation) ?>
                </h2>

                <p class="text-indigo-600 text-sm mt-2">
                    Formation active
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <p class="text-slate-500 text-sm">Nombre de connexions</p>

                <h2 class="text-3xl font-bold mt-3">
                    <?= $historyCount ?>
                </h2>

                <p class="text-slate-400 text-sm mt-2">
                    Connexions enregistrées
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <p class="text-slate-500 text-sm">Statut du compte</p>

                <h2 class="text-xl font-bold text-green-600 mt-3">
                    Actif
                </h2>

                <p class="text-slate-400 text-sm mt-2">
                    Compte membre
                </p>
            </div>

        </div>


        <div class="grid lg:grid-cols-3 gap-6">

            <!-- INFORMATIONS PERSONNELLES -->
            <section class="lg:col-span-1 bg-white border border-slate-200 rounded-2xl p-7">

                <h2 class="text-xl font-bold mb-6">Mon profil</h2>

                <div class="w-20 h-20 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center text-2xl font-bold mb-5">
                    <?= strtoupper(substr($_SESSION['prenom'], 0, 1) . substr($_SESSION['nom'], 0, 1)) ?>
                </div>

                <h3 class="font-bold text-xl">
                    <?= htmlspecialchars($_SESSION['prenom'] . ' ' . $_SESSION['nom']) ?>
                </h3>

                <p class="text-slate-500 text-sm mt-1">
                    <?= htmlspecialchars($_SESSION['email']) ?>
                </p>

                <div class="border-t border-slate-200 mt-6 pt-6 space-y-5">

                    <div>
                        <p class="text-slate-400 text-sm">Nom</p>
                        <p class="font-semibold mt-1">
                            <?= htmlspecialchars($_SESSION['nom']) ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-400 text-sm">Prénom</p>
                        <p class="font-semibold mt-1">
                            <?= htmlspecialchars($_SESSION['prenom']) ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-400 text-sm">Formation</p>
                        <p class="font-semibold mt-1">
                            <?= htmlspecialchars($formation) ?>
                        </p>
                    </div>

                </div>

            </section>


            <!-- HISTORIQUE -->
            <section class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-7">

                <div class="flex justify-between items-center mb-6">

                    <h2 class="text-xl font-bold">
                        Historique des connexions
                    </h2>

                    <span class="bg-indigo-100 text-indigo-700 text-xs font-bold px-3 py-2 rounded-full">
                        <?= $historyCount ?> connexions
                    </span>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead>
                            <tr class="text-slate-400 text-sm border-b border-slate-200">
                                <th class="py-4">#</th>
                                <th class="py-4">Date</th>
                                <th class="py-4">Heure</th>
                                <th class="py-4">Statut</th>
                            </tr>
                        </thead>

                        <tbody class="text-sm">

                            <?php if ($historyCount > 0): ?>

                                <?php foreach ($history as $index => $connection): ?>

                                    <?php
                                    $date = strtotime($connection['historique']);
                                    ?>

                                    <tr class="border-b border-slate-100">

                                        <td class="py-5">
                                            <?= $index + 1 ?>
                                        </td>

                                        <td class="py-5">
                                            <?= date('d/m/Y', $date) ?>
                                        </td>

                                        <td class="py-5">
                                            <?= date('H:i:s', $date) ?>
                                        </td>

                                        <td class="py-5">
                                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                                Réussie
                                            </span>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="4" class="py-6 text-center text-slate-400">
                                        Aucun historique disponible.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>

</section>

<?php endif; ?>


<!-- FOOTER -->
<footer class="text-center py-7 border-t border-slate-200 text-slate-500 text-sm">
    © 2026 Espace Membre. Tous droits réservés.
</footer>


<!-- NAVIGATION -->
<script>

function showPage(pageId) {

    const page = document.getElementById(pageId);

    // Empêcher l'accès au profil sans connexion
    if (!page || (pageId === 'profile' && <?= $isLoggedIn ? 'false' : 'true' ?>)) {
        showPage('login');
        return;
    }

    document.querySelectorAll('.page').forEach(function(page) {
        page.classList.add('hidden');
    });

    page.classList.remove('hidden');

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

}

// Afficher la bonne page après redirection
const pageHash = window.location.hash;

if (pageHash === '#profile') {
    showPage('profile');
} else if (pageHash === '#login') {
    showPage('login');
} else {
    showPage('home');
}

</script>

</body>
</html>
