<?php require __DIR__ . '/../../layout/header.php'; ?>

<div class="max-w-xl mx-auto">
    <div class="mb-8">
        <a href="index.php?page=salles" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-blue-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Retour à la liste des salles
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Nouvelle Salle</h1>
        <p class="text-slate-500">Ajoutez un nouvel espace de cours ou laboratoire.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
        <form action="index.php?page=salles&action=ajouter" method="POST" class="p-8">
            <div class="space-y-6">
                <!-- Nom Salle -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Nom / Numéro de la Salle</label>
                    <input type="text" name="nom_salle" placeholder="ex: Salle 101, Amphi B" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none">
                </div>

                <!-- Capacité -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Capacité (Nb places)</label>
                    <input type="number" name="capacite" placeholder="ex: 30"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none">
                </div>

                <!-- Type Salle -->
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Type de Salle</label>
                    <select name="type_salle" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 outline-none">
                        <option value="Cours">Cours</option>
                        <option value="TP">TP</option>
                        <option value="Amphi">Amphi</option>
                        <option value="Labo">Labo</option>
                    </select>
                </div>
            </div>

            <div class="mt-10 flex items-center justify-end gap-3 border-t border-slate-100 pt-8">
                <a href="index.php?page=salles" class="px-6 py-3 text-sm font-bold text-slate-500 hover:text-slate-700">Annuler</a>
                <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 transition-all active:scale-95">
                    Créer la Salle
                </button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../layout/footer.php'; ?>
