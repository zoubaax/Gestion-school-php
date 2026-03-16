<?php require __DIR__ . '/../../layout/header.php'; ?>

<div class="max-w-7xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Academic Modules</h1>
            <p class="text-slate-500 mt-1">Manage courses, credit hours, and department assignments.</p>
        </div>
        <a href="index.php?page=modules&action=ajouter" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/20 transition-all active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Add New Module
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Module Code</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Module Name</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Department (Filière)</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Contact Hours</th>
                        <th class="px-8 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($modules)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center text-slate-400">
                                No modules found in the system.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($modules as $m): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-5">
                                <span class="px-3 py-1 bg-slate-100 text-slate-700 rounded-lg text-xs font-bold font-mono border border-slate-200">
                                    <?php echo htmlspecialchars($m['code_m']); ?>
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <p class="text-sm font-bold text-slate-900"><?php echo htmlspecialchars($m['nom_m']); ?></p>
                                <p class="text-[10px] text-slate-400 font-medium uppercase tracking-tight">Core Curriculum</p>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-indigo-500"></div>
                                    <span class="text-sm text-slate-600 font-medium"><?php echo htmlspecialchars($m['filiere_label'] ?? 'General'); ?></span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-bold">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <?php echo $m['volume_horaire'] ?? '--'; ?>h
                                </span>
                            </td>
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="index.php?page=modules&action=modifier&id=<?php echo $m['id']; ?>" 
                                       class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    <a href="index.php?page=modules&action=supprimer&id=<?php echo $m['id']; ?>" 
                                       class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all"
                                       onclick="return confirm('Are you sure you want to delete this module?')">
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

<?php require __DIR__ . '/../../layout/footer.php'; ?>
