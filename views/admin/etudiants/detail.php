<?php require __DIR__ . '/../../layout/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="index.php?page=etudiants" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Détails de l'étudiant</h1>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="h-32 bg-gradient-to-r from-blue-600 to-indigo-600"></div>
        
        <div class="px-8 pb-8 -mt-16">
            <div class="flex flex-col md:flex-row items-start md:items-end gap-6 mb-8">
                <div class="w-32 h-32 rounded-2xl overflow-hidden border-4 border-white shadow-xl bg-white">
                    <?php if ($etudiant['photo'] && file_exists($etudiant['photo'])): ?>
                        <img src="<?php echo $etudiant['photo']; ?>" alt="Photo" class="w-full h-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400">
                            <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="flex-1 mb-2">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-xs font-bold uppercase tracking-wider mb-2"><?php echo htmlspecialchars($etudiant['code']); ?></span>
                    <h2 class="text-2xl font-bold text-slate-900"><?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?></h2>
                    <p class="text-slate-500"><?php echo htmlspecialchars($etudiant['intitulef'] ?? 'Non assigné'); ?></p>
                </div>
                
                <div class="flex gap-2 mb-2">
                    <a href="index.php?page=etudiants&action=modifier&code=<?php echo $etudiant['code']; ?>" class="px-4 py-2 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 transition-all">
                        Modifier
                    </a>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2">Informations personnelles</h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Date de naissance</label>
                            <p class="text-slate-900 font-medium"><?php echo $etudiant['date_naissance'] ? date('d/m/Y', strtotime($etudiant['date_naissance'])) : 'Non renseigné'; ?></p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Email</label>
                            <p class="text-slate-900 font-medium"><?php echo htmlspecialchars($etudiant['email'] ?? 'Non renseigné'); ?></p>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Téléphone</label>
                            <p class="text-slate-900 font-medium"><?php echo htmlspecialchars($etudiant['telephone'] ?? 'Non renseigné'); ?></p>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-2">Résultats académiques</h3>
                    
                    <div class="flex items-center gap-4">
                        <div class="w-20 h-20 rounded-2xl bg-slate-50 flex items-center justify-center">
                            <span class="text-2xl font-bold <?php echo EtudiantModel::getNoteColor($etudiant['note']); ?>">
                                <?php echo $etudiant['note'] !== null ? $etudiant['note'] : '-'; ?>
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Note sur 20</p>
                            <?php if ($etudiant['note'] !== null): ?>
                                <p class="text-lg font-bold 
                                    <?php 
                                    $mention = EtudiantModel::getMention($etudiant['note']);
                                    if ($mention == 'Très Bien') echo 'text-emerald-600';
                                    elseif ($mention == 'Bien') echo 'text-blue-600';
                                    elseif ($mention == 'Assez Bien') echo 'text-amber-600';
                                    elseif ($mention == 'Passable') echo 'text-slate-600';
                                    else echo 'text-rose-600';
                                    ?>">
                                    <?php echo $mention; ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../layout/footer.php'; ?>
