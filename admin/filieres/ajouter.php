<?php
require_once '../../includes/auth_check_admin.php';
require_once '../../config/database.php';
include '../../includes/header.php';
?>

<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold text-blue-900 mb-6">Ajouter une filière</h1>
    
    <form action="ajouter_traitement.php" method="POST" class="bg-white rounded-lg shadow-lg p-6">
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Code *</label>
            <input type="text" name="codef" required maxlength="10"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Intitulé *</label>
            <input type="text" name="intitulef" required maxlength="100"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Responsable</label>
            <input type="text" name="responsable" maxlength="100"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nombre de places</label>
            <input type="number" name="nbplaces" min="0"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
        </div>
        
        <div class="flex justify-end space-x-2 mt-6">
            <a href="liste.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Annuler</a>
            <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">Ajouter</button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>