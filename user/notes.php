<?php
require_once '../includes/auth_check_user.php';
require_once '../config/database.php';
include '../includes/header.php';

$pdo = getConnexion();

// Récupérer les notes de l'étudiant
$stmt = $pdo->prepare("
    SELECT e.*, f.intitulef 
    FROM etudiants e 
    LEFT JOIN filieres f ON e.filiere = f.codef 
    WHERE e.code = ?
");
$stmt->execute([$_SESSION['etudiant_id']]);
$etudiant = $stmt->fetch();

// Calculer la moyenne de la filière
$stmt = $pdo->prepare("
    SELECT AVG(note) as moyenne_filiere 
    FROM etudiants 
    WHERE filiere = ? AND note IS NOT NULL
");
$stmt->execute([$etudiant['filiere']]);
$moyenne_filiere = $stmt->fetch()['moyenne_filiere'] ?? 0;

// Classement
$stmt = $pdo->prepare("
    SELECT code, nom, prenom, note,
           RANK() OVER (ORDER BY note DESC) as rang
    FROM etudiants 
    WHERE filiere = ? AND note IS NOT NULL
");
$stmt->execute([$etudiant['filiere']]);
$classement = $stmt->fetchAll();

$rang = 0;
foreach ($classement as $index => $e) {
    if ($e['code'] == $_SESSION['etudiant_id']) {
        $rang = $index + 1;
        break;
    }
}

function getMention($note) {
    if ($note === null) return 'Non évalué';
    if ($note >= 16) return 'Très Bien';
    if ($note >= 14) return 'Bien';
    if ($note >= 12) return 'Assez Bien';
    if ($note >= 10) return 'Passable';
    return 'Insuffisant';
}

function getStatut($note) {
    if ($note === null) return 'En attente';
    if ($note >= 10) return 'Reçu';
    return 'Ajourné';
}
?>

<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Mes Performances</h1>
        <p class="text-slate-500 mt-1">Suivez vos résultats et votre progression académique.</p>
    </div>
    
    <!-- Hero Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Main Note -->
        <div class="md:col-span-1 bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex flex-col items-center justify-center text-center">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-4">Moyenne Personnelle</p>
            <div class="relative inline-flex items-center justify-center">
                <svg class="w-32 h-32 transform -rotate-90">
                    <circle cx="64" cy="64" r="58" stroke="currentColor" stroke-width="8" fill="transparent" class="text-slate-100" />
                    <circle cx="64" cy="64" r="58" stroke="currentColor" stroke-width="8" fill="transparent" 
                            stroke-dasharray="<?php echo (2 * pi() * 58); ?>" 
                            stroke-dashoffset="<?php echo (2 * pi() * 58) * (1 - ($etudiant['note'] ?? 0)/20); ?>" 
                            class="<?php echo ($etudiant['note'] ?? 0) >= 10 ? 'text-emerald-500' : 'text-rose-500'; ?>" />
                </svg>
                <div class="absolute flex flex-col items-center">
                    <span class="text-3xl font-black text-slate-900"><?php echo $etudiant['note'] ?? 'N/A'; ?></span>
                    <span class="text-[10px] font-bold text-slate-400">/20</span>
                </div>
            </div>
            <div class="mt-6">
                <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-[10px] font-bold uppercase tracking-wider">
                    <?php echo getMention($etudiant['note']); ?>
                </span>
            </div>
        </div>
        
        <!-- Comparative Stats -->
        <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="bg-slate-900 rounded-3xl p-6 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-24 h-24 bg-blue-500/10 blur-[40px] rounded-full"></div>
                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Moyenne Filière</p>
                <p class="text-3xl font-bold"><?php echo round($moyenne_filiere, 2); ?><span class="text-sm text-slate-500 ml-1">/20</span></p>
                <div class="mt-4 flex items-center gap-2">
                    <?php 
                    $diff = ($etudiant['note'] ?? 0) - $moyenne_filiere;
                    $is_above = $diff >= 0;
                    ?>
                    <span class="flex items-center gap-1 text-[10px] font-bold <?php echo $is_above ? 'text-emerald-400' : 'text-rose-400'; ?>">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="<?php echo $is_above ? 'M5.293 7.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L6.707 7.707a1 1 0 01-1.414 0z' : 'M14.707 12.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 14.586V3a1 1 0 112 0v11.586l2.293-2.293a1 1 0 011.414 0z'; ?>" clip-rule="evenodd" />
                        </svg>
                        <?php echo abs(round($diff, 2)); ?> pts
                    </span>
                    <span class="text-[10px] text-slate-600 font-medium">écart vs groupe</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Rang Académique</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-4xl font-black text-slate-900"><?php echo $rang > 0 ? '#' . $rang : 'N/A'; ?></span>
                    <span class="text-sm text-slate-400 font-bold">sur <?php echo count($classement); ?></span>
                </div>
                <div class="mt-4 flex items-center gap-2">
                    <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-indigo-500 rounded-full" style="width: <?php echo count($classement) > 0 ? (1 - ($rang-1)/count($classement)) * 100 : 0; ?>%"></div>
                    </div>
                </div>
            </div>

            <div class="sm:col-span-2 bg-emerald-50 rounded-3xl p-6 border border-emerald-100 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-2xl shadow-sm text-emerald-600">
                        <?php echo getStatut($etudiant['note']) == 'Reçu' ? '🎉' : '⏳'; ?>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-emerald-600/60 uppercase tracking-widest">Résultat Final</p>
                        <h4 class="text-lg font-bold text-emerald-900"><?php echo getStatut($etudiant['note']) == 'Reçu' ? 'ADMIS' : 'EN ATTENTE'; ?></h4>
                    </div>
                </div>
                <button class="px-6 py-2 bg-emerald-600 text-white font-bold rounded-xl text-sm shadow-lg shadow-emerald-500/20">
                    Relevé PDF
                </button>
            </div>
        </div>
    </div>
    
    <!-- Ranking Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900">Classement Filière : <?php echo htmlspecialchars($etudiant['intitulef']); ?></h2>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-bold uppercase"><?php echo count($classement); ?> Étudiants</span>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Rang</th>
                        <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Étudiant</th>
                        <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Note</th>
                        <th class="px-8 py-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Mention</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($classement as $index => $e): ?>
                    <?php $is_me = $e['code'] == $_SESSION['etudiant_id']; ?>
                    <tr class="<?php echo $is_me ? 'bg-blue-50/50' : 'hover:bg-slate-50/50 transition-colors'; ?>">
                        <td class="px-8 py-4">
                            <?php if ($index == 0): ?>
                                <span class="w-8 h-8 rounded-full bg-yellow-400 text-yellow-900 flex items-center justify-center font-black text-xs">1</span>
                            <?php elseif ($index == 1): ?>
                                <span class="w-8 h-8 rounded-full bg-slate-300 text-slate-600 flex items-center justify-center font-black text-xs">2</span>
                            <?php elseif ($index == 2): ?>
                                <span class="w-8 h-8 rounded-full bg-orange-300 text-orange-900 flex items-center justify-center font-black text-xs">3</span>
                            <?php else: ?>
                                <span class="px-2 text-sm font-bold text-slate-400">#<?php echo $index + 1; ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-8 py-4">
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-bold <?php echo $is_me ? 'text-blue-900' : 'text-slate-700'; ?>">
                                    <?php echo htmlspecialchars($e['prenom'] . ' ' . $e['nom']); ?>
                                </span>
                                <?php if ($is_me): ?>
                                    <span class="px-2 py-0.5 bg-blue-600 text-white text-[9px] font-bold rounded-full uppercase">MOI</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-8 py-4 text-center">
                            <span class="text-sm font-bold <?php echo $e['note'] >= 10 ? 'text-emerald-600' : 'text-rose-600'; ?>">
                                <?php echo $e['note']; ?><span class="text-[10px] opacity-40 ml-0.5">/20</span>
                            </span>
                        </td>
                        <td class="px-8 py-4">
                            <span class="text-[10px] font-bold uppercase tracking-tight
                                <?php
                                $m = getMention($e['note']);
                                if ($m == 'Très Bien') echo 'text-emerald-500';
                                elseif ($m == 'Bien') echo 'text-blue-500';
                                elseif ($m == 'Assez Bien') echo 'text-amber-500';
                                elseif ($m == 'Passable') echo 'text-slate-500';
                                else echo 'text-rose-500';
                                ?>">
                                <?php echo $m; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>

<?php include '../includes/footer.php'; ?>