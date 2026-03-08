<?php
require_once '../includes/auth_check_admin.php';
require_once '../config/database.php';
include '../includes/header.php';

$pdo = getConnexion();

// Statistiques
$stats = [];

$result = $pdo->query("SELECT COUNT(*) as total FROM etudiants");
$stats['total_etudiants'] = $result->fetch()['total'];

$result = $pdo->query("SELECT COUNT(*) as total FROM filieres");
$stats['total_filieres'] = $result->fetch()['total'];

$result = $pdo->query("SELECT COUNT(*) as total FROM etudiants WHERE Note >= 10");
$stats['reçus'] = $result->fetch()['total'];

$result = $pdo->query("SELECT COUNT(*) as total FROM etudiants WHERE Note < 10 OR Note IS NULL");
$stats['ajournes'] = $result->fetch()['total'];

$result = $pdo->query("SELECT AVG(Note) as moyenne FROM etudiants WHERE Note IS NOT NULL");
$stats['moyenne'] = round($result->fetch()['moyenne'] ?? 0, 2);

$result = $pdo->query("SELECT COUNT(*) as total FROM documents");
$stats['total_documents'] = $result->fetch()['total'];

// Meilleur étudiant
$result = $pdo->query("
    SELECT e.*, f.IntituleF 
    FROM etudiants e 
    LEFT JOIN filieres f ON e.Filiere = f.CodeF 
    WHERE e.Note IS NOT NULL 
    ORDER BY e.Note DESC 
    LIMIT 1
");
$meilleur = $result->fetch();
?>

<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Bonjour, <?php echo htmlspecialchars($_SESSION['login']); ?> 👋</h1>
            <p class="text-slate-500 mt-1">Voici un aperçu de l'activité académique aujourd'hui.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 shadow-sm">
                <?php echo date('d F Y'); ?>
            </span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        <!-- Total Étudiants -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl group-hover:bg-blue-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Étudiants</h3>
            <p class="text-3xl font-bold text-slate-900 mt-1"><?php echo $stats['total_etudiants']; ?></p>
        </div>
        
        <!-- Total Filières -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Secteurs</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Filières</h3>
            <p class="text-3xl font-bold text-slate-900 mt-1"><?php echo $stats['total_filieres']; ?></p>
        </div>
        
        <!-- Moyenne Générale -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center justify-between mb-4">
                <div class="p-3 bg-pink-50 text-pink-600 rounded-xl group-hover:bg-pink-600 group-hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Performance</span>
            </div>
            <h3 class="text-slate-500 text-sm font-medium">Moyenne Globale</h3>
            <p class="text-3xl font-bold text-slate-900 mt-1"><?php echo $stats['moyenne']; ?><span class="text-lg text-slate-400">/20</span></p>
        </div>

        <!-- Étudiants Reçus -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all border-l-4 border-l-emerald-500">
            <h3 class="text-slate-500 text-sm font-medium uppercase tracking-tight">Réussite</h3>
            <div class="flex items-end justify-between mt-2">
                <p class="text-3xl font-bold text-emerald-600"><?php echo $stats['reçus']; ?></p>
                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg">Admis</span>
            </div>
        </div>

        <!-- Étudiants Ajournés -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all border-l-4 border-l-rose-500">
            <h3 class="text-slate-500 text-sm font-medium uppercase tracking-tight">Rattrapage</h3>
            <div class="flex items-end justify-between mt-2">
                <p class="text-3xl font-bold text-rose-600"><?php echo $stats['ajournes']; ?></p>
                <span class="text-xs font-bold text-rose-600 bg-rose-50 px-2 py-1 rounded-lg">Ajournés</span>
            </div>
        </div>

        <!-- Documents -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition-all border-l-4 border-l-amber-500">
            <h3 class="text-slate-500 text-sm font-medium uppercase tracking-tight">Ressources</h3>
            <div class="flex items-end justify-between mt-2">
                <p class="text-3xl font-bold text-amber-600"><?php echo $stats['total_documents']; ?></p>
                <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg">Fichiers</span>
            </div>
        </div>
    </div>

    <!-- Spotlight Section -->
    <?php if ($meilleur): ?>
    <div class="relative overflow-hidden bg-slate-900 rounded-3xl p-8 mb-10 shadow-xl shadow-slate-200">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-64 h-64 bg-blue-500/10 blur-[80px] rounded-full"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-64 h-64 bg-purple-500/10 blur-[80px] rounded-full"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
            <div class="w-24 h-24 bg-gradient-to-tr from-yellow-400 to-orange-500 rounded-2xl flex items-center justify-center text-4xl shadow-lg shadow-orange-500/20 animate-bounce">
                🏆
            </div>
            <div class="flex-1 text-center md:text-left">
                <span class="inline-block px-3 py-1 bg-blue-500/20 text-blue-400 text-[10px] font-bold uppercase tracking-widest rounded-full mb-3">Major de Promotion</span>
                <h2 class="text-2xl font-bold text-white mb-2">
                    <?php echo htmlspecialchars($meilleur['prenom'] . ' ' . $meilleur['nom']); ?>
                </h2>
                <p class="text-slate-400 font-medium">
                    Filière: <span class="text-slate-200"><?php echo htmlspecialchars($meilleur['intitulef'] ?? 'N/A'); ?></span> 
                    <span class="mx-3 text-slate-700">|</span>
                    Note: <span class="text-emerald-400 font-bold"><?php echo $meilleur['note']; ?>/20</span>
                </p>
            </div>
            <a href="etudiants/detail.php?code=<?php echo $meilleur['code']; ?>" class="px-6 py-3 bg-white text-slate-900 font-bold rounded-xl hover:bg-slate-100 transition-all shadow-lg">
                Voir le profil
            </a>
        </div>
    </div>
    <?php endif; ?>

    <div class="flex items-center gap-2 p-4 bg-slate-100/50 rounded-2xl text-xs text-slate-400">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Dernière connexion enregistrée : <?php echo $_SESSION['heure_connexion']; ?> • Base de données PostgreSQL stable
    </div>
</div>

<?php include '../includes/footer.php'; ?>