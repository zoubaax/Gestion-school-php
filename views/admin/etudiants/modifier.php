<?php require __DIR__ . '/../../layout/header.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="index.php?page=etudiants" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
        <h1 class="text-3xl font-bold text-slate-900">Modifier l'étudiant</h1>
    </div>
    
    <form action="index.php?page=etudiants&action=modifier&code=<?php echo $etudiant['code']; ?>" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Code</label>
                <input type="text" value="<?php echo htmlspecialchars($etudiant['code']); ?>" disabled
                       class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-slate-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Nom *</label>
                <input type="text" name="nom" required maxlength="50" value="<?php echo htmlspecialchars($etudiant['nom']); ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Prénom *</label>
                <input type="text" name="prenom" required maxlength="50" value="<?php echo htmlspecialchars($etudiant['prenom']); ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Filière</label>
                <select name="filiere" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                    <option value="">Sélectionner</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?php echo $f['codef']; ?>" <?php echo $etudiant['filiere'] == $f['codef'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($f['intitulef']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Note (/20)</label>
                <input type="number" name="note" step="0.01" min="0" max="20" value="<?php echo $etudiant['note']; ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-bold text-slate-700 mb-2">Date de naissance</label>
                <input type="date" name="date_naissance" value="<?php echo $etudiant['date_naissance']; ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div class="mb-4 col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" maxlength="100" value="<?php echo htmlspecialchars($etudiant['email'] ?? ''); ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div class="mb-4 col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Téléphone</label>
                <input type="text" name="telephone" maxlength="20" value="<?php echo htmlspecialchars($etudiant['telephone'] ?? ''); ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
            </div>
            
            <div class="mb-4 col-span-2">
                <label class="block text-sm font-bold text-slate-700 mb-2">Photo de profil</label>
                <?php if ($etudiant['photo']): ?>
                    <div class="mb-2">
                        <img src="<?php echo $etudiant['photo']; ?>" alt="Photo actuelle" class="w-24 h-24 object-cover rounded-xl">
                    </div>
                <?php endif; ?>
                <input type="file" name="photo" accept="image/jpeg,image/png"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition-all">
                <p class="text-xs text-slate-500 mt-1">Laissez vide pour conserver la photo actuelle. Formats acceptés : JPG, PNG (max 2 Mo)</p>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-slate-100">
            <a href="index.php?page=etudiants" class="px-6 py-2.5 bg-slate-100 text-slate-700 font-bold rounded-xl hover:bg-slate-200 transition-all">Annuler</a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all">Enregistrer</button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../../layout/footer.php'; ?>
