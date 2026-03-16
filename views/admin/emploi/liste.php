<?php require __DIR__ . '/../../layout/header.php'; ?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div class="space-y-1">
            <div class="flex items-center gap-3">
                <div class="h-10 w-1 bg-gradient-to-b from-indigo-500 to-purple-500 rounded-full"></div>
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                        Emploi du temps
                    </h1>
                    <p class="text-slate-500 text-lg mt-1">Gestion des horaires académiques</p>
                </div>
            </div>
        </div>
        
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="index.php?page=emploi&action=ajouter" 
           class="inline-flex items-center gap-3 px-6 py-3.5 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white font-semibold rounded-2xl shadow-lg shadow-indigo-500/30 hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Nouveau créneau</span>
        </a>
        <?php endif; ?>
    </div>

    <!-- Filter Section (Admin only) -->
    <?php if ($_SESSION['role'] === 'admin'): ?>
    <div class="mb-10">
        <div class="bg-white/80 backdrop-blur-sm rounded-3xl shadow-sm border border-slate-200/80 p-6">
            <form action="index.php" method="GET" class="flex flex-col md:flex-row items-end gap-4">
                <input type="hidden" name="page" value="emploi">
                <div class="flex-1 w-full">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                            Sélectionner une filière
                        </span>
                    </label>
                    <div class="relative">
                        <select name="filiere" 
                                class="w-full appearance-none px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-700 font-medium focus:outline-none focus:ring-4 focus:ring-indigo-500/20 focus:border-indigo-300 transition-all cursor-pointer">
                            <option value="" class="text-slate-400">Choisir une filière...</option>
                            <?php foreach ($filieres as $f): ?>
                                <option value="<?php echo $f['codef']; ?>" <?php echo $filiere_code === $f['codef'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($f['intitulef']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <button type="submit" 
                        class="px-8 py-3.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold rounded-xl shadow-md hover:shadow-lg transition-all duration-200 transform hover:-translate-y-0.5">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Afficher
                    </span>
                </button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Schedule Display -->
    <?php if ($filiere_code): ?>
        <!-- Filière Header -->
        <?php 
        $selectedFiliere = array_filter($filieres, fn($f) => $f['codef'] === $filiere_code);
        $filiereName = !empty($selectedFiliere) ? reset($selectedFiliere)['intitulef'] : '';
        ?>
        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-8 w-1 bg-emerald-400 rounded-full"></div>
                <h2 class="text-xl font-bold text-slate-800">
                    <?php echo htmlspecialchars($filiereName); ?>
                </h2>
                <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold">
                    <?php echo count($emploi); ?> cours
                </span>
            </div>
            <div class="flex items-center gap-2 text-sm text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2 1 3 3 3h10c2 0 3-1 3-3V7c0-2-1-3-3-3H7c-2 0-3 1-3 3z"/>
                </svg>
                <span>Semaine du 18 au 24 Mars 2024</span>
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto scrollbar-thin scrollbar-thumb-slate-200 scrollbar-track-slate-50">
                <table class="w-full min-w-[900px]">
                    <!-- Table Header -->
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-200">
                            <th class="px-8 py-5 text-left">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Jour</span>
                            </th>
                            <th class="px-8 py-5 text-left">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Horaire</span>
                            </th>
                            <th class="px-8 py-5 text-left">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Module</span>
                            </th>
                            <th class="px-8 py-5 text-left">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Salle</span>
                            </th>
                            <th class="px-8 py-5 text-left">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Professeur</span>
                            </th>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                            <th class="px-8 py-5 text-right">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Actions</span>
                            </th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    
                    <!-- Table Body -->
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($emploi)): ?>
                            <tr>
                                <td colspan="6" class="px-8 py-16">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <div class="w-20 h-20 bg-slate-100 rounded-2xl flex items-center justify-center mb-4">
                                            <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">Aucun cours programmé</p>
                                        <p class="text-slate-400 text-sm mt-1">Cette filière n'a pas d'emploi du temps pour le moment</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($emploi as $index => $slot): ?>
                            <tr class="hover:bg-slate-50/70 transition-colors group <?php echo $index % 2 === 0 ? 'bg-white' : 'bg-slate-50/30'; ?>">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-indigo-400"></div>
                                        <span class="font-semibold text-slate-700"><?php echo $slot['jour']; ?></span>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-xl text-sm font-medium">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <?php echo substr($slot['heure_debut'], 0, 5); ?> - <?php echo substr($slot['heure_fin'], 0, 5); ?>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <div>
                                        <p class="font-semibold text-slate-800"><?php echo htmlspecialchars($slot['nom_m']); ?></p>
                                        <p class="text-xs text-slate-400 font-mono mt-0.5"><?php echo htmlspecialchars($slot['code_m']); ?></p>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <?php if (!empty($slot['nom_salle'])): ?>
                                    <div class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                        <span class="text-slate-600 font-medium"><?php echo htmlspecialchars($slot['nom_salle']); ?></span>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-slate-400 italic">Non assignée</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-8 py-5">
                                    <?php if (!empty($slot['professeur'])): ?>
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                                            <span class="text-xs font-bold text-indigo-600">
                                                <?php 
                                                $nameParts = explode(' ', $slot['professeur']);
                                                echo strtoupper(substr($nameParts[0] ?? '', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
                                                ?>
                                            </span>
                                        </div>
                                        <span class="text-slate-600"><?php echo htmlspecialchars($slot['professeur']); ?></span>
                                    </div>
                                    <?php else: ?>
                                    <span class="text-slate-400 italic">Non assigné</span>
                                    <?php endif; ?>
                                </td>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                <td class="px-8 py-5 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="index.php?page=emploi&action=edit&id=<?php echo $slot['id']; ?>" 
                                           class="p-2 text-slate-400 hover:text-indigo-600 rounded-lg hover:bg-indigo-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </a>
                                        <a href="index.php?page=emploi&action=supprimer&id=<?php echo $slot['id']; ?>&filiere=<?php echo $filiere_code; ?>" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce créneau ?')"
                                           class="p-2 text-slate-400 hover:text-rose-500 rounded-lg hover:bg-rose-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Stats -->
        <div class="mt-6 flex items-center justify-between text-sm">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5">
                    <div class="w-2 h-2 rounded-full bg-indigo-400"></div>
                    <span class="text-slate-500">Total heures: 
                        <span class="font-semibold text-slate-700"><?php echo count($emploi); ?> cours</span>
                    </span>
                </div>
            </div>
            <div class="text-slate-400">
                Dernière mise à jour: <?php echo date('d/m/Y H:i'); ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="bg-gradient-to-br from-indigo-50 to-purple-50/50 rounded-3xl border border-indigo-100/50 p-16 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 bg-gradient-to-br from-indigo-100 to-purple-100 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-inner">
                    <svg class="w-12 h-12 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-indigo-900 mb-2">Sélectionnez une filière</h3>
                <p class="text-indigo-600/70 text-lg mb-8">
                    Choisissez une filière dans le menu déroulant pour consulter son emploi du temps.
                </p>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="index.php?page=emploi&action=ajouter" 
                   class="inline-flex items-center gap-2 px-6 py-3 bg-white text-indigo-600 font-semibold rounded-xl shadow-sm hover:shadow-md transition-all border border-indigo-200 hover:border-indigo-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Créer le premier cours
                </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Add custom scrollbar styles -->
<style>
.scrollbar-thin::-webkit-scrollbar {
    height: 6px;
}
.scrollbar-thin::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 20px;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 20px;
}
.scrollbar-thin::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>

<?php require __DIR__ . '/../../layout/footer.php'; ?>