<?php
require_once '../includes/auth_check_user.php';
require_once '../config/database.php';
include '../includes/header.php';

$pdo = getConnexion();

// Récupérer les documents
$stmt = $pdo->prepare("
    SELECT d.*, u.login as uploader 
    FROM documents d
    JOIN utilisateurs u ON d.uploaded_by = u.id
    WHERE d.etudiant_id = ?
    ORDER BY d.uploaded_at DESC
");
$stmt->execute([$_SESSION['etudiant_id']]);
$documents = $stmt->fetchAll();
?>

<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Espace Documents</h1>
        <p class="text-slate-500 mt-1">Consultez et téléchargez vos supports de cours et administratifs.</p>
    </div>
    
    <?php if (empty($documents)): ?>
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-16 text-center">
            <div class="w-20 h-20 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <h2 class="text-xl font-bold text-slate-900">Aucun document pour le moment</h2>
            <p class="text-slate-400 mt-2">Dès qu'un administrateur partagera un document avec vous, il apparaîtra ici.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($documents as $doc): ?>
            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 hover:shadow-lg transition-all group">
                <div class="flex flex-col h-full">
                    <div class="flex items-start justify-between mb-6">
                        <div class="p-4 bg-blue-50 text-blue-600 rounded-2xl group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-lg text-[10px] font-bold uppercase tracking-wider italic">
                            .<?php echo pathinfo($doc['nom_fichier'], PATHINFO_EXTENSION); ?>
                        </span>
                    </div>
                    
                    <div class="flex-1">
                        <h3 class="font-bold text-slate-900 text-lg mb-2 truncate" title="<?php echo htmlspecialchars($doc['nom_fichier']); ?>">
                            <?php echo htmlspecialchars($doc['nom_fichier']); ?>
                        </h3>
                        <div class="grid grid-cols-2 gap-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-6">
                            <div>
                                <p class="text-slate-300 mb-1 leading-none">Taille</p>
                                <p class="text-slate-500"><?php echo round($doc['taille'] / 1024, 2); ?> Ko</p>
                            </div>
                            <div>
                                <p class="text-slate-300 mb-1 leading-none">Date</p>
                                <p class="text-slate-500"><?php echo date('d M Y', strtotime($doc['uploaded_at'])); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center text-[10px] font-bold text-slate-500 uppercase">
                                <?php echo substr($doc['uploader'], 0, 1); ?>
                            </div>
                            <span class="text-[10px] text-slate-400 font-medium">Par <?php echo htmlspecialchars($doc['uploader']); ?></span>
                        </div>
                        <a href="../<?php echo $doc['chemin']; ?>" download 
                           class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-bold text-sm transition-colors">
                            <span>Télécharger</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

<?php include '../includes/footer.php'; ?>