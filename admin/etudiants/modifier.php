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
$stmt = $pdo->prepare("SELECT * FROM etudiants WHERE code = ?");
$stmt->execute([$_GET['code']]);
$etudiant = $stmt->fetch();

if (!$etudiant) {
    header('Location: liste.php');
    exit();
}

// Récupérer les filières
$filieres = $pdo->query("SELECT * FROM filieres ORDER BY codef")->fetchAll();
?>

<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-blue-900 mb-6">Modifier l'étudiant</h1>
    
    <form action="modifier_traitement.php" method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-lg p-6">
        <input type="hidden" name="code_original" value="<?php echo htmlspecialchars($etudiant['code']); ?>">
        
        <div class="grid grid-cols-2 gap-4">
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Code</label>
                <input type="text" value="<?php echo htmlspecialchars($etudiant['code']); ?>" 
                       class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-100" readonly>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nom *</label>
                <input type="text" name="nom" required maxlength="50"
                       value="<?php echo htmlspecialchars($etudiant['nom']); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Prénom *</label>
                <input type="text" name="prenom" required maxlength="50"
                       value="<?php echo htmlspecialchars($etudiant['prenom']); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Filière</label>
                <select name="filiere" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    <option value="">Sélectionner</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?php echo $f['codef']; ?>" 
                            <?php echo ($etudiant['filiere'] == $f['codef']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($f['intitulef']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Note (/20)</label>
                <input type="number" name="note" step="0.01" min="0" max="20"
                       value="<?php echo htmlspecialchars($etudiant['note']); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Date de naissance</label>
                <input type="date" name="date_naissance"
                       value="<?php echo htmlspecialchars($etudiant['date_naissance']); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4 col-span-2">
                <label class="block text-gray-700 font-bold mb-2">Email</label>
                <input type="email" name="email" maxlength="100"
                       value="<?php echo htmlspecialchars($etudiant['email']); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <div class="mb-4 col-span-2">
                <label class="block text-gray-700 font-bold mb-2">Téléphone</label>
                <input type="text" name="telephone" maxlength="20"
                       value="<?php echo htmlspecialchars($etudiant['telephone']); ?>"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>
            
            <?php if ($etudiant['photo']): ?>
            <div class="mb-4 col-span-2">
                <label class="block text-gray-700 font-bold mb-2">Photo actuelle</label>
                <img src="../../<?php echo htmlspecialchars($etudiant['photo']); ?>" alt="Photo" class="w-32 h-32 object-cover rounded">
            </div>
            <?php endif; ?>
            
            <div class="mb-4 col-span-2">
                <label class="block text-gray-700 font-bold mb-2">Nouvelle photo (optionnel)</label>
                <input type="file" name="photo" accept="image/jpeg,image/png"
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                <p class="text-sm text-gray-500 mt-1">Laissez vide pour conserver la photo actuelle</p>
            </div>
        </div>
        
        <div class="flex justify-end space-x-2 mt-6">
            <a href="liste.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Annuler</a>
            <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">Modifier</button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>