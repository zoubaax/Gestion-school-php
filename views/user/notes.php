<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="index.php?page=profil" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Mes Notes</h1>
            <p class="text-slate-500 mt-1">Consultez vos résultats académiques.</p>
        </div>
    </div>
    
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">
        <div class="flex flex-col md:flex-row items-center gap-8 mb-8">
            <div class="w-32 h-32 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white shadow-xl">
                <div class="text-center">
                    <span class="text-4xl font-bold"><?php echo $etudiant['note'] !== null ? $etudiant['note'] : '-'; ?></span>
                    <span class="text-sm block opacity-80">/20</span>
                </div>
            </div>
            
            <div class="flex-1 text-center md:text-left">
                <h2 class="text-2xl font-bold text-slate-900 mb-2"><?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?></h2>
                <p class="text-slate-500 mb-4"><?php echo htmlspecialchars($etudiant['intitulef'] ?? 'Non assigné'); ?></p>
                
                <?php if ($etudiant['note'] !== null): ?>
                    <?php 
                    $mention = EtudiantModel::getMention($etudiant['note']);
                    $mentionColor = '';
                    if ($mention == 'Très Bien') $mentionColor = 'bg-emerald-100 text-emerald-700';
                    elseif ($mention == 'Bien') $mentionColor = 'bg-blue-100 text-blue-700';
                    elseif ($mention == 'Assez Bien') $mentionColor = 'bg-amber-100 text-amber-700';
                    elseif ($mention == 'Passable') $mentionColor = 'bg-slate-100 text-slate-700';
                    else $mentionColor = 'bg-rose-100 text-rose-700';
                    ?>
                    <span class="inline-block px-4 py-2 rounded-xl text-sm font-bold <?php echo $mentionColor; ?>">
                        Mention: <?php echo $mention; ?>
                    </span>
                <?php else: ?>
                    <span class="inline-block px-4 py-2 bg-slate-100 text-slate-600 rounded-xl text-sm font-bold">
                        Note non disponible
                    </span>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if ($etudiant['note'] !== null): ?>
        <div class="border-t border-slate-100 pt-8">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Détails</h3>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                    <span class="text-slate-600 font-medium">Note obtenue</span>
                    <span class="font-bold text-slate-900"><?php echo $etudiant['note']; ?>/20</span>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                    <span class="text-slate-600 font-medium">Mention</span>
                    <span class="font-bold <?php echo $mentionColor; ?> px-3 py-1 rounded-lg"><?php echo $mention; ?></span>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl">
                    <span class="text-slate-600 font-medium">Résultat</span>
                    <?php if ($etudiant['note'] >= 10): ?>
                        <span class="font-bold text-emerald-600 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Admis
                        </span>
                    <?php else: ?>
                        <span class="font-bold text-rose-600 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                            Ajourné
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
