<?php
require_once '../../includes/auth_check_admin.php';
require_once '../../config/database.php';
include '../../includes/header.php';

$pdo = getConnexion();

// Récupérer les filières
$filieres = $pdo->query("SELECT * FROM filieres ORDER BY codef")->fetchAll();

// Paramètres de recherche
$recherche = $_GET['recherche'] ?? '';
$filiere_filter = $_GET['filiere'] ?? '';

// Construction de la requête
$sql = "SELECT e.*, f.intitulef 
        FROM etudiants e 
        LEFT JOIN filieres f ON e.filiere = f.codef 
        WHERE 1=1";
$params = [];
if (!empty($recherche)) {
    $sql .= " AND (e.nom ILIKE ? OR e.prenom ILIKE ? OR e.code ILIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

if (!empty($filiere_filter)) {
    $sql .= " AND e.filiere = ?";
    $params[] = $filiere_filter;
}

$sql .= " ORDER BY e.code";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$etudiants = $stmt->fetchAll();

function getMention($note) {
    if ($note === null) return 'Non évalué';
    if ($note >= 16) return 'Très Bien';
    if ($note >= 14) return 'Bien';
    if ($note >= 12) return 'Assez Bien';
    if ($note >= 10) return 'Passable';
    return 'Insuffisant';
}

function getNoteColor($note) {
    if ($note === null) return 'text-gray-400';
    if ($note >= 12) return 'text-green-600 font-bold';
    if ($note >= 10) return 'text-orange-600';
    return 'text-red-600';
}
?>

<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Gestion des Étudiants</h1>
            <p class="text-slate-500 mt-1">Gérez la base de données académique et les performances.</p>
        </div>
        <a href="ajouter.php" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvel Étudiant
        </a>
    </div>

    <!-- Filters Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-8">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 ml-1">Recherche</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </span>
                    <input type="text" name="recherche" value="<?php echo htmlspecialchars($recherche); ?>" 
                           placeholder="Nom, prénom ou code..."
                           class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm">
                </div>
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2 ml-1">Filière</label>
                <select name="filiere" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all text-sm appearance-none">
                    <option value="">Toutes les filières</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?php echo $f['codef']; ?>" <?php echo $filiere_filter == $f['codef'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($f['intitulef']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="md:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 py-2.5 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition-all text-sm">
                    Filtrer
                </button>
                <?php if (!empty($recherche) || !empty($filiere_filter)): ?>
                    <a href="liste.php" class="p-2.5 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition-all" title="Réinitialiser">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Identifiant</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Candidat</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Filière</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Résultat</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($etudiants)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center gap-3 text-slate-400">
                                    <svg class="w-12 h-12 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p class="font-medium">Aucun étudiant trouvé</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($etudiants as $e): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <span class="inline-block px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold">
                                    <?php echo htmlspecialchars($e['code']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs uppercase">
                                        <?php echo substr($e['prenom'], 0, 1) . substr($e['nom'], 0, 1); ?>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900"><?php echo htmlspecialchars($e['prenom'] . ' ' . $e['nom']); ?></p>
                                        <p class="text-[10px] text-slate-400 font-medium">Inscrit le 12/09/2023</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-slate-600 font-medium"><?php echo htmlspecialchars($e['intitulef'] ?? 'N/A'); ?></p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <span class="text-sm font-bold <?php echo getNoteColor($e['note']); ?>">
                                        <?php echo $e['note'] !== null ? $e['note'] . '<span class="text-[10px] text-slate-400">/20</span>' : 'N/A'; ?>
                                    </span>
                                    <?php if ($e['note'] !== null): ?>
                                    <span class="text-[10px] uppercase tracking-tighter font-extrabold mt-0.5 
                                        <?php
                                        $mention = getMention($e['note']);
                                        if ($mention == 'Très Bien') echo 'text-emerald-500';
                                        elseif ($mention == 'Bien') echo 'text-blue-500';
                                        elseif ($mention == 'Assez Bien') echo 'text-amber-500';
                                        elseif ($mention == 'Passable') echo 'text-slate-500';
                                        else echo 'text-rose-500';
                                        ?>">
                                        <?php echo $mention; ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="detail.php?code=<?php echo $e['code']; ?>" 
                                       class="p-2 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Détails">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <a href="modifier.php?code=<?php echo $e['code']; ?>" 
                                       class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all" title="Modifier">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <a href="supprimer.php?code=<?php echo $e['code']; ?>" 
                                       class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all" title="Supprimer"
                                       onclick="return confirm('Confirmer la suppression de cet étudiant ?')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Placeholder -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
            <p class="text-xs font-medium text-slate-500">Affichage de <?php echo count($etudiants); ?> résultat(s)</p>
            <div class="flex gap-2 text-xs font-bold">
                <span class="px-3 py-1 bg-white border border-slate-200 rounded text-slate-400 cursor-not-allowed">Précédent</span>
                <span class="px-3 py-1 bg-blue-600 text-white rounded shadow-sm shadow-blue-500/20">1</span>
                <span class="px-3 py-1 bg-white border border-slate-200 rounded text-slate-600 hover:bg-slate-50 cursor-pointer">Suivant</span>
            </div>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>