<?php require __DIR__ . '/../../layout/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <a href="index.php?page=emploi" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Retour à l'emploi du temps
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Ajouter un cours</h1>
        <p class="text-slate-500">Programmez un nouveau créneau horaire dans le planning.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
        <form action="index.php?page=emploi&action=ajouter" method="POST" class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Filière -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Filière</label>
                    <select name="filiere_code" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none">
                        <option value="">Sélectionner...</option>
                        <?php foreach ($filieres as $f): ?>
                            <option value="<?php echo $f['codef']; ?>"><?php echo htmlspecialchars($f['intitulef']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Module -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Module (Matière)</label>
                    <select name="module_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none">
                        <option value="">Sélectionner...</option>
                        <?php foreach ($modules as $m): ?>
                            <option value="<?php echo $m['id']; ?>"><?php echo htmlspecialchars($m['nom_m']); ?> (<?php echo $m['filiere_label']; ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Jour -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Jour</label>
                    <select name="jour" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none">
                        <option value="Lundi">Lundi</option>
                        <option value="Mardi">Mardi</option>
                        <option value="Mercredi">Mercredi</option>
                        <option value="Jeudi">Jeudi</option>
                        <option value="Vendredi">Vendredi</option>
                        <option value="Samedi">Samedi</option>
                    </select>
                </div>

                <!-- Salle -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Salle</label>
                    <select name="salle_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none">
                        <option value="">Sélectionner une salle...</option>
                        <?php foreach ($salles as $s): ?>
                            <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['nom_salle']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Heure Début -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Heure de début</label>
                    <input type="time" name="heure_debut" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none">
                </div>

                <!-- Heure Fin -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Heure de fin</label>
                    <input type="time" name="heure_fin" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none">
                </div>

                <!-- Professeur -->
                <div class="space-y-2 md:col-span-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Professeur</label>
                    <input type="text" name="professeur" placeholder="Nom de l'enseignant" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 outline-none">
                </div>
            </div>

            <div class="mt-10 flex items-center justify-end gap-3 border-t border-slate-100 pt-8">
                <a href="index.php?page=emploi" class="px-6 py-3 text-sm font-bold text-slate-500 hover:text-slate-700">Annuler</a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transition-all active:scale-95">
                    Enregistrer le cours
                </button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../layout/footer.php'; ?>
