<?php
require_once '../includes/auth_check_user.php';
require_once '../config/database.php';
include '../includes/header.php';

$pdo = getConnexion();

$stmt = $pdo->prepare("
    SELECT e.*, f.intitulef 
    FROM etudiants e 
    LEFT JOIN filieres f ON e.filiere = f.codef 
    WHERE e.code = ?
");
$stmt->execute([$_SESSION['etudiant_id']]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: ../logout.php');
    exit();
}
?>

<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Mon Profil</h1>
        <p class="text-slate-500 mt-1">Vos informations académiques et personnelles.</p>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Profile Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="h-24 bg-gradient-to-r from-blue-600 to-indigo-600"></div>
                <div class="px-6 pb-8 -mt-12 text-center">
                    <div class="inline-block p-1 bg-white rounded-2xl shadow-xl mb-4">
                        <div class="w-32 h-32 rounded-xl overflow-hidden">
                            <?php if ($etudiant['photo'] && file_exists('../' . $etudiant['photo'])): ?>
                                <img src="../<?php echo htmlspecialchars($etudiant['photo']); ?>" 
                                     alt="Photo" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-600 font-bold text-3xl uppercase">
                                    <?php echo strtoupper(substr($etudiant['prenom'], 0, 1) . substr($etudiant['nom'], 0, 1)); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900"><?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?></h2>
                    <p class="text-slate-400 text-sm font-medium mt-1">ID: <?php echo htmlspecialchars($etudiant['code']); ?></p>
                    
                    <div class="mt-6 pt-6 border-t border-slate-100 flex flex-col gap-3">
                        <a href="notes.php" class="w-full py-2.5 bg-slate-50 text-slate-600 font-bold rounded-xl hover:bg-slate-100 transition-all text-sm">
                            Consulter mes notes
                        </a>
                        <a href="changer_password.php" class="w-full py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all text-sm">
                            Sécurité
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Details Card -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
                <h3 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Informations Personnelles
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Filière</label>
                        <p class="text-slate-900 font-semibold p-3 bg-slate-50 rounded-xl"><?php echo htmlspecialchars($etudiant['intitulef'] ?? 'Non assigné'); ?></p>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Date de Naissance</label>
                        <p class="text-slate-900 font-semibold p-3 bg-slate-50 rounded-xl">
                            <?php echo $etudiant['date_naissance'] ? date('d/m/Y', strtotime($etudiant['date_naissance'])) : 'Non renseigné'; ?>
                        </p>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Adresse Email</label>
                        <p class="text-slate-900 font-semibold p-3 bg-slate-50 rounded-xl truncate"><?php echo htmlspecialchars($etudiant['email'] ?? 'Non renseigné'); ?></p>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-1.5">Numéro de Téléphone</label>
                        <p class="text-slate-900 font-semibold p-3 bg-slate-50 rounded-xl"><?php echo htmlspecialchars($etudiant['telephone'] ?? 'Non renseigné'); ?></p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 rounded-3xl p-8 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 blur-[50px] rounded-full"></div>
                <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Détails de Session
                </h3>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-1">IP Locale</p>
                        <p class="text-sm font-mono text-slate-300"><?php echo $_SERVER['REMOTE_ADDR']; ?></p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-1">Connexion</p>
                        <p class="text-xs text-slate-300"><?php echo date('H:i', strtotime($_SESSION['heure_connexion'])); ?></p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-1">Système</p>
                        <p class="text-xs text-slate-300">PostgreSQL</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider mb-1">Status</p>
                        <span class="inline-flex items-center gap-1.5 text-[10px] text-emerald-400 font-bold"><span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span> ACTIF</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<?php include '../includes/footer.php'; ?>