<?php
require_once '../includes/auth_check_user.php';
include '../includes/header.php';
?>

<div class="max-w-md mx-auto">
    <h1 class="text-3xl font-bold text-blue-900 mb-6">Changer mon mot de passe</h1>
    
    <?php if (isset($_SESSION['erreur'])): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php 
            echo $_SESSION['erreur'];
            unset($_SESSION['erreur']);
            ?>
        </div>
    <?php endif; ?>
    
    <form action="changer_password_traitement.php" method="POST" class="bg-white rounded-lg shadow-lg p-6">
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Mot de passe actuel</label>
            <input type="password" name="current_password" required
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nouveau mot de passe</label>
            <input type="password" name="new_password" required minlength="8"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            <p class="text-sm text-gray-500 mt-1">Minimum 8 caractères</p>
        </div>
        
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Confirmer le nouveau mot de passe</label>
            <input type="password" name="confirm_password" required minlength="8"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
        </div>
        
        <div class="flex justify-end space-x-2 mt-6">
            <a href="profil.php" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Annuler</a>
            <button type="submit" class="bg-blue-900 text-white px-4 py-2 rounded hover:bg-blue-800">Changer</button>
        </div>
    </form>
</div>

<?php include '../includes/footer.php'; ?>