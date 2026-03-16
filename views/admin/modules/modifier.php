<?php require __DIR__ . '/../../layout/header.php'; ?>

<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <a href="index.php?page=modules" class="inline-flex items-center text-sm font-medium text-slate-500 hover:text-indigo-600 transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Modules
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-2">Edit Module</h1>
        <p class="text-slate-500">Update information for module: <span class="text-indigo-600"><?php echo htmlspecialchars($module['nom_m']); ?></span></p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
        <form action="index.php?page=modules&action=modifier&id=<?php echo $module['id']; ?>" method="POST" class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Module Code -->
                <div class="space-y-2">
                    <label for="code_m" class="text-sm font-bold text-slate-700 ml-1">Module Code</label>
                    <input type="text" name="code_m" id="code_m" value="<?php echo htmlspecialchars($module['code_m']); ?>" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                </div>

                <!-- Module Name -->
                <div class="space-y-2">
                    <label for="nom_m" class="text-sm font-bold text-slate-700 ml-1">Module Name</label>
                    <input type="text" name="nom_m" id="nom_m" value="<?php echo htmlspecialchars($module['nom_m']); ?>" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                </div>

                <!-- Department / Filiere -->
                <div class="space-y-2">
                    <label for="code_f" class="text-sm font-bold text-slate-700 ml-1">Department (Filière)</label>
                    <select name="code_f" id="code_f" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none appearance-none">
                        <?php foreach ($filieres as $f): ?>
                            <option value="<?php echo htmlspecialchars($f['codef']); ?>" <?php echo $f['codef'] === $module['code_f'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($f['intitulef']); ?> (<?php echo htmlspecialchars($f['codef']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Contact Hours -->
                <div class="space-y-2">
                    <label for="volume_horaire" class="text-sm font-bold text-slate-700 ml-1">Total Hours</label>
                    <div class="relative">
                        <input type="number" name="volume_horaire" id="volume_horaire" value="<?php echo (int)$module['volume_horaire']; ?>" required
                               class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm font-medium">hours</span>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex items-center justify-end gap-3 border-t border-slate-100 pt-8">
                <a href="index.php?page=modules" class="px-6 py-3 text-sm font-bold text-slate-500 hover:text-slate-700 transition-colors">Cancel</a>
                <button type="submit" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transition-all active:scale-95">
                    Update Module
                </button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../../layout/footer.php'; ?>
