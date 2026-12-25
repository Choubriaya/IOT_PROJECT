<?php

require __DIR__."/DAL/devicesDAL.php";

if (!isset($_GET["id"])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET["id"];

$device = getDevicesById($id);

if (empty($device)) {
    header("Location: index.php");
    exit();
}

$locations = getLocations();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un équipement</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <main class="max-w-xl mx-auto p-6">

        <div class="bg-white p-6 rounded-xl shadow">

            <h1 class="text-2xl font-bold mb-6">
                Modifier un équipement
            </h1>

            <form action="update.php" method="POST">

                <input type="hidden" name="id"
                       value="<?php echo $device['id']; ?>">

                <div class="mb-4">
                    <label class="block mb-2">Nom</label>

                    <input type="text" name="name"
                           value="<?php echo htmlspecialchars($device['name']); ?>"
                           class="w-full border p-2 rounded"
                           required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Numéro de série</label>

                    <input type="text" name="serial_number"
                           value="<?php echo htmlspecialchars($device['serial_number']); ?>"
                           class="w-full border p-2 rounded"
                           required>
                </div>

                <div class="mb-4">
                    <label class="block mb-2">État</label>

                    <select name="status" class="w-full border p-2 rounded">

                        <option value="En ligne"
                            <?php if ($device['status'] == "En ligne") echo "selected"; ?>>
                            En ligne
                        </option>

                        <option value="Hors ligne"
                            <?php if ($device['status'] == "Hors ligne") echo "selected"; ?>>
                            Hors ligne
                        </option>

                        <option value="En maintenance"
                            <?php if ($device['status'] == "En maintenance") echo "selected"; ?>>
                            En maintenance
                        </option>

                    </select>
                </div>

                <div class="mb-6">
                    <label class="block mb-2">Lieu</label>

                    <select name="location_id" class="w-full border p-2 rounded" required>

                        <?php
                        for ($i = 0; $i < count($locations); $i++) {
                        ?>

                            <option value="<?php echo $locations[$i][0]; ?>"
                                <?php if ($device['location_id'] == $locations[$i][0]) echo "selected"; ?>>

                                <?php echo htmlspecialchars($locations[$i][1]); ?>

                            </option>

                        <?php
                        }
                        ?>

                    </select>
                </div>

                <div class="flex justify-between">

                    <a href="index.php"
                       class="bg-gray-300 px-4 py-2 rounded">
                        Annuler
                    </a>

                    <button type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded">
                        Enregistrer
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
