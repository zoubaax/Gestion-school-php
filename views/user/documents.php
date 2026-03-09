<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="index.php?page=profil" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Mes Documents</h1>
            <p class="text-slate-500 mt-1">Consultez vos documents académiques.</p>
        </div>
    </div>
    
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <?php if (empty($documents)): ?>
            <div class="p-12 text-center">
                <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 mb-2">Aucun document</h3>
                <p class="text-slate-500">Vous n'avez pas encore de documents disponibles.</p>
            </div>
        <?php else: ?>
            <div class="divide-y divide-slate-100">
                <?php foreach ($documents as $doc): ?>
                <div class="p-6 flex items-center gap-4 hover:bg-slate-50 transition-colors">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-bold text-slate-900 truncate"><?php echo htmlspecialchars($doc['nom_fichier']); ?></h4>
                        <p class="text-xs text-slate-500 mt-1">
                            <?php echo ucfirst(str_replace('_', ' ', $doc['type_doc'])); ?> • 
                            <?php echo round($doc['taille'] / 1024, 2); ?> Ko • 
                            Ajouté le <?php echo date('d/m/Y', strtotime($doc['uploaded_at'])); ?>
                        </p>
                    </div>
                    <a href="<?php echo $doc['chemin']; ?>" target="_blank" 
                       class="px-4 py-2 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 transition-all">
                        Télécharger
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
