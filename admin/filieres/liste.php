<?php
require_once '../../includes/auth_check_admin.php';
require_once '../../config/database.php';
include '../../includes/header.php';

$pdo = getConnexion();

// Récupérer les filières avec le nombre d'étudiants
$sql = "
    SELECT f.*, COUNT(e.code) as nb_etudiants 
    FROM filieres f 
    LEFT JOIN etudiants e ON f.codef = e.filiere 
    GROUP BY f.codef 
    ORDER BY f.codef
";
$filieres = $pdo->query($sql)->fetchAll();
?>

<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Gestion des Filières</h1>
            <p class="text-slate-500 mt-1">Organisez les secteurs d'activité et les capacités d'accueil.</p>
        </div>
        <a href="ajouter.php" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Nouvelle Filière
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Secteur</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Responsable</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Inscrits / Capacité</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">État</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($filieres)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center text-slate-400">
                                Aucune filière trouvée
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($filieres as $f): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center text-slate-500 font-bold text-xs">
                                        <?php echo htmlspecialchars($f['codef']); ?>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-900"><?php echo htmlspecialchars($f['intitulef']); ?></p>
                                        <p class="text-[10px] text-slate-400 font-medium uppercase tracking-tight">UPF Académie</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-sm text-slate-600 font-medium"><?php echo htmlspecialchars($f['responsable'] ?? 'Non assigné'); ?></p>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex items-center justify-between w-full max-w-[100px] text-[10px] font-bold">
                                        <span class="text-blue-600"><?php echo $f['nb_etudiants']; ?></span>
                                        <span class="text-slate-300"><?php echo $f['nbplaces'] ?? '∞'; ?></span>
                                    </div>
                                    <div class="w-full max-w-[100px] h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <?php 
                                        $percent = ($f['nbplaces'] > 0) ? ($f['nb_etudiants'] / $f['nbplaces']) * 100 : 0;
                                        $bar_color = $percent > 90 ? 'bg-rose-500' : ($percent > 70 ? 'bg-amber-500' : 'bg-blue-500');
                                        ?>
                                        <div class="h-full <?php echo $bar_color; ?> rounded-full" style="width: <?php echo min(100, $percent); ?>%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                <?php if ($f['nb_etudiants'] >= ($f['nbplaces'] ?? 999)): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-rose-50 text-rose-600 rounded-lg text-[10px] font-bold uppercase">Complet</span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold uppercase">Ouvert</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="modifier.php?code=<?php echo $f['codef']; ?>" 
                                       class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <a href="supprimer.php?code=<?php echo $f['codef']; ?>" 
                                       class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all"
                                       onclick="return confirm('Supprimer cette filière ?')">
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
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

<?php include '../../includes/footer.php'; ?>