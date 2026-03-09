<?php require __DIR__ . '/../../layout/header.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="index.php?page=filieres" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Modifier la filière</h1>
    </div>
    
    <form action="index.php?page=filieres&action=modifier&code=<?php echo $filiere['codef']; ?>" method="POST" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Code</label>
                <input type="text" value="<?php echo htmlspecialchars($filiere['codef']); ?>" disabled
                       class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500">
            </div>
            
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Intitulé *</label>
                <input type="text" name="intitulef" required maxlength="100" value="<?php echo htmlspecialchars($filiere['intitulef']); ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Responsable</label>
                <input type="text" name="responsable" maxlength="100" value="<?php echo htmlspecialchars($filiere['responsable'] ?? ''); ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nombre de places</label>
                <input type="number" name="nbplaces" min="1" value="<?php echo $filiere['nbplaces']; ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-slate-100">
            <a href="index.php?page=filieres" class="px-6 py-2.5 bg-slate-100 text-slate-700 font-bold rounded-xl hover:bg-slate-200 transition-all">Annuler</a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all">Enregistrer</button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../../layout/footer.php'; ?>
