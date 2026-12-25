
<?php
require __DIR__."/DAL/devicesDAL.php";

$search = $_GET["search"] ?? "";
$status = $_GET["status"] ?? "";
$devices = getDevices($search);
// echo "<pre>";
// var_dump($devices[0][1]);
// echo "</pre>";

$filteredDevices = [];

for ($i = 0; $i < count($devices); $i++) {
      
    // $nameMatch = ($devices[$i][1] == $search);
    $statusMatch = ($status == "" || $devices[$i][3] == $status);

    if ($statusMatch) {
        $filteredDevices[] = $devices[$i];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IoT Monitoring</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="hidden md:flex w-64 bg-slate-900 text-white flex-col p-6">

            <div class="mb-12">
                <h1 class="text-2xl font-bold tracking-wide">
                    <span class="text-blue-400">IoT</span> Monitoring
                </h1>
                <p class="text-slate-400 text-sm mt-2">Smart Management Platform</p>
            </div>

            <nav class="space-y-3">
                <a href="index.php"
                   class="flex items-center gap-3 bg-blue-600 px-4 py-3 rounded-xl font-medium">
                    <span>▦</span> Dashboard
                </a>
            </nav>

            <div class="mt-auto border-t border-slate-700 pt-5">
                <p class="text-xs text-slate-400">IoT Management System</p>
                <p class="text-sm text-slate-300 mt-1">Version 1.0</p>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6 md:p-10">

            <!-- HEADER -->
            <header class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-10">

                <div>
                    <p class="text-sm text-blue-600 font-semibold mb-1">OVERVIEW</p>
                    <h2 class="text-3xl font-bold text-slate-800">
                        Gestion des équipements
                    </h2>
                    <p class="text-slate-500 mt-2">
                        Gérez et surveillez vos équipements IoT.
                    </p>
                </div>

                <a href="create.php"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl shadow-md font-medium text-center transition">
                    + Ajouter un équipement
                </a>

            </header>

            <!-- STATISTICS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <p class="text-slate-500 text-sm">Total équipements</p>
                    <h3 class="text-3xl font-bold text-slate-800 mt-3">
                        <?php echo count($devices); ?>
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">Équipements enregistrés</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <p class="text-slate-500 text-sm">Équipements affichés</p>
                    <h3 class="text-3xl font-bold text-blue-600 mt-3">
                        <?php echo count($filteredDevices); ?>
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">Résultats de recherche</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                    <p class="text-slate-500 text-sm">État du système</p>
                    <h3 class="text-xl font-bold text-green-600 mt-3">
                        ● Monitoring actif
                    </h3>
                    <p class="text-xs text-slate-400 mt-2">Gestion des appareils</p>
                </div>

            </div>

            <!-- TABLE CONTAINER -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

                <div class="p-6 border-b border-slate-100">

                    <h3 class="text-xl font-bold text-slate-800">
                        Liste des équipements
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        Rechercher et filtrer vos appareils.
                    </p>

                    <!-- SEARCH AND FILTER -->
                    <form method="GET" action="index.php"
                          class="flex flex-col md:flex-row gap-3 mt-5">

                        <input
                            type="text"
                            name="search"
                            placeholder="Rechercher par nom..."
                            value="<?php echo htmlspecialchars($search); ?>"
                            class="flex-1 border border-slate-200 bg-slate-50 p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >

                        <select name="status"
                                class="border border-slate-200 bg-slate-50 p-3 rounded-xl outline-none focus:ring-2 focus:ring-blue-500">

                            <option value="">Tous les états</option>

                            <option value="En ligne"
                                <?php if ($status == "En ligne") echo "selected"; ?>>
                                En ligne
                            </option>

                            <option value="Hors ligne"
                                <?php if ($status == "Hors ligne") echo "selected"; ?>>
                                Hors ligne
                            </option>

                            <option value="En maintenance"
                                <?php if ($status == "En maintenance") echo "selected"; ?>>
                                En maintenance
                            </option>

                        </select>

                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-medium transition">
                            Rechercher
                        </button>

                        <a href="index.php"
                           class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-5 py-3 rounded-xl text-center transition">
                            Réinitialiser
                        </a>

                    </form>

                </div>

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">

                            <tr>
                                <th class="px-6 py-4">ID</th>
                                <th class="px-6 py-4">Nom</th>
                                <th class="px-6 py-4">Numéro de série</th>
                                <th class="px-6 py-4">État</th>
                                <th class="px-6 py-4">Lieu</th>
                                <th class="px-6 py-4">Actions</th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-100">

                        <?php
                        for($i = 0; $i < count($filteredDevices); $i++) {

                            echo "<tr class='hover:bg-slate-50 transition'>";

                            echo "<td class='px-6 py-5 text-slate-500 font-medium'>" . $filteredDevices[$i][0] . "</td>";

                            echo "<td class='px-6 py-5 font-semibold text-slate-800'>" . htmlspecialchars($filteredDevices[$i][1], ENT_QUOTES,'UTF-8') . "</td>";

                            echo "<td class='px-6 py-5 text-slate-500'>" . htmlspecialchars($filteredDevices[$i][2], ENT_QUOTES,'UTF-8') . "</td>";

                            echo "<td class='px-6 py-5'>";

                            if ($filteredDevices[$i][3] == "En ligne") {
                                echo "<span class='bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold'>● En ligne</span>";
                            } elseif ($filteredDevices[$i][3] == "Hors ligne") {
                                echo "<span class='bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold'>● Hors ligne</span>";
                            } else {
                                echo "<span class='bg-amber-100 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold'>● En maintenance</span>";
                            }

                            echo "</td>";

                            echo "<td class='px-6 py-5 text-slate-600'>" . htmlspecialchars($filteredDevices[$i][4], ENT_QUOTES,'UTF-8') . "</td>";

                            echo "<td class='px-6 py-5 whitespace-nowrap'>";

                            echo "<a href='edit.php?id=" . $filteredDevices[$i][0] . "' class='text-blue-600 hover:text-blue-800 font-medium mr-3'>Modifier</a>";

                            echo "<a href='delete.php?id=" . $filteredDevices[$i][0] . "' class='text-red-500 hover:text-red-700 font-medium'>Supprimer</a>";

                            echo "</td>";

                            echo "</tr>";
                        }
                        ?>

                        </tbody>

                    </table>

                    <?php if (count($filteredDevices) == 0) { ?>

                        <div class="text-center py-12">
                            <p class="text-slate-400 text-lg">Aucun équipement trouvé.</p>
                            <p class="text-slate-400 text-sm mt-2">
                                Essayez une autre recherche ou réinitialisez les filtres.
                            </p>
                        </div>

                    <?php } ?>

                </div>

                <!-- FOOTER -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100">
                    <p class="text-sm text-slate-500">
                        <?php echo count($filteredDevices); ?> équipement(s) affiché(s)
                    </p>
                </div>

            </div>

            <footer class="text-center text-slate-400 text-xs mt-8">
                IoT Monitoring Platform 
            </footer>

        </main>

    </div>

</body>
</html>
