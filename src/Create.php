<?php
session_start();
require __DIR__."/DAL/devicesDAL.php";
$locations= getLocations();
$erreurs=$_SESSION["erreurs"]??[];
unset($_SESSION["erreurs"]);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un équipement</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <header class="bg-slate-900 text-white p-5">
        <h1 class="text-2xl font-bold">IoT Monitoring</h1>
        <p class="text-gray-400">Gestion des équipements</p>
    </header>

    <main class="max-w-6xl mx-auto p-6">

        <div class="mb-6">

            <h2 class="text-2xl font-bold text-gray-800">
                Ajouter un équipement
            </h2>
            <?php  if(!empty($erreurs)){ ?>
            <div class="text-red-700 p-6 mb-4"> 
            <?php foreach($erreurs as $erreur){ ?>
           <p><?= htmlspecialchars($erreur) ?></p>
            <?php } ?>
            </div>
            <?php }?>
            <p class="text-gray-500">
                Remplissez les informations de votre équipement
            </p>

        </div>

        <div class="bg-white rounded-xl shadow p-6">

            <form action="save.php" method="POST">

                <div class="mb-4">

                    <label class="block text-gray-700 mb-2">
                        Nom de l'équipement
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="w-full border rounded-lg p-3"
                        placeholder="Ex : Capteur de température"
                    >

                </div>

                <div class="mb-4">

                    <label class="block text-gray-700 mb-2">
                        Numéro de série
                    </label>

                    <input
                        type="text"
                        name="serial_number"
                        class="w-full border rounded-lg p-3"
                        placeholder="Ex : SN001"
                    >

                </div>

                <div class="mb-4">

                    <label class="block text-gray-700 mb-2">
                        État
                    </label>

                    <select
                        name="status"
                        class="w-full border rounded-lg p-3">

                        <option value="En ligne">En ligne</option>
                        <option value="Hors ligne">Hors ligne</option>
                        <option value="Maintenance">Maintenance</option>

                    </select>

                </div>

                <div class="mb-4">

                    <label class="block text-gray-700 mb-2">
                        Localisation (ID)
                    </label>

                     <select name="location_id" class="w-full border rounded-lg p-3">

        <?php foreach($locations as $location) { ?>

            <option value="<?= $location[0] ?>">
                <?= $location[1] ?>
            </option>

        <?php } ?>

    </select>
                </div>

                <div class="flex gap-3 mt-6">

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                        Ajouter
                    </button>

                    <a href="index.php"
                       class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg">
                        Annuler
                    </a>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
