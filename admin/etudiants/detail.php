<?php
require_once '../../includes/auth_check_admin.php';
require_once '../../config/database.php';
include '../../includes/header.php';

if (!isset($_GET['code'])) {
    header('Location: liste.php');
    exit();
}

$pdo = getConnexion();

// Récupérer l'étudiant
$stmt = $pdo->prepare("
    SELECT e.*, f.intitulef 
    FROM etudiants e 
    LEFT JOIN filieres f ON e.filiere = f.codef 
    WHERE e.code = ?
");
$stmt->execute([$_GET['code']]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: liste.php');
    exit();
}

// Récupérer les documents
$stmt = $pdo->prepare("SELECT * FROM documents WHERE etudiant_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$_GET['code']]);
$documents = $stmt->fetchAll();

function getMention($note) {
    if ($note === null) return 'Non évalué';
    if ($note >= 16) return 'Très Bien';
    if ($note >= 14) return 'Bien';
    if ($note >= 12) return 'Assez Bien';
    if ($note >= 10) return 'Passable';
    return 'Insuffisant';
}
?>

<div class="mb-6">
    <a href="liste.php" class="text-blue-600 hover:text-blue-900">← Retour à la liste</a>
</div>

<div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="bg-gradient-to-r from-blue-900 to-pink-600 text-white px-6 py-4">
        <h2 class="text-2xl font-bold">Fiche détaillée</h2>
    </div>
    
    <div class="p-6">
        <div class="flex flex-col md:flex-row">
            <!-- Photo -->
            <div class="md:w-1/4 mb-6 md:mb-0">
                <div class="text-center">
                    <div class="w-48 h-48 mx-auto rounded-lg overflow-hidden border-4 border-blue-900">
                        <?php if ($etudiant['photo'] && file_exists('../../' . $etudiant['photo'])): ?>
                            <img src="../../<?php echo htmlspecialchars($etudiant['photo']); ?>" 
                                 alt="Photo" class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                <span class="text-4xl text-gray-400">📷</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Informations -->
            <div class="md:w-3/4 md:pl-8">
                <h3 class="text-2xl font-bold text-blue-900 mb-4">
                    <?php echo htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']); ?>
                </h3>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Code</p>
                        <p class="font-medium"><?php echo htmlspecialchars($etudiant['code']); ?></p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Filière</p>
                        <p class="font-medium"><?php echo htmlspecialchars($etudiant['intitulef'] ?? 'Non assigné'); ?></p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Note</p>
                        <p class="font-medium <?php echo $etudiant['note'] >= 10 ? 'text-green-600' : 'text-red-600'; ?>">
                            <?php echo $etudiant['note'] !== null ? $etudiant['note'] . '/20' : 'Non évalué'; ?>
                        </p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Mention</p>
                        <p class="font-medium"><?php echo getMention($etudiant['note']); ?></p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Date de naissance</p>
                        <p class="font-medium"><?php echo $etudiant['date_naissance'] ? date('d/m/Y', strtotime($etudiant['date_naissance'])) : 'Non renseigné'; ?></p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-medium"><?php echo htmlspecialchars($etudiant['email'] ?? 'Non renseigné'); ?></p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Téléphone</p>
                        <p class="font-medium"><?php echo htmlspecialchars($etudiant['telephone'] ?? 'Non renseigné'); ?></p>
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-600">Date d'inscription</p>
                        <p class="font-medium"><?php echo date('d/m/Y', strtotime($etudiant['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Documents -->
        <div class="mt-8">
            <h3 class="text-xl font-bold text-blue-900 mb-4">Documents</h3>
            
            <form action="upload_document.php" method="POST" enctype="multipart/form-data" class="mb-6">
                <input type="hidden" name="etudiant_id" value="<?php echo $etudiant['code']; ?>">
                
                <div class="flex gap-4">
                    <div class="flex-1">
                        <select name="type_doc" required class="w-full px-3 py-2 border border-gray-300 rounded">
                            <option value="">Type de document</option>
                            <option value="releve_notes">Relevé de notes</option>
                            <option value="attestation">Attestation</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    <div class="flex-2">
                        <input type="file" name="document" accept=".pdf" required
                               class="w-full px-3 py-2 border border-gray-300 rounded">
                    </div>
                    <button type="submit" class="bg-blue-900 text-white px-6 py-2 rounded hover:bg-blue-800">
                        Uploader
                    </button>
                </div>
            </form>
            
            <?php if (empty($documents)): ?>
                <p class="text-gray-500 text-center py-4">Aucun document</p>
            <?php else: ?>
                <div class="grid grid-cols-1 gap-4">
                    <?php foreach ($documents as $doc): ?>
                    <div class="flex items-center justify-between bg-gray-50 p-4 rounded">
                        <div>
                            <p class="font-medium"><?php echo htmlspecialchars($doc['nom_fichier']); ?></p>
                            <p class="text-sm text-gray-600">
                                Type: <?php echo $doc['type_doc']; ?> | 
                                Taille: <?php echo round($doc['taille'] / 1024, 2); ?> Ko | 
                                Date: <?php echo date('d/m/Y H:i', strtotime($doc['uploaded_at'])); ?>
                            </p>
                        </div>
                        <a href="../../<?php echo $doc['chemin']; ?>" download 
                           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Télécharger
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>