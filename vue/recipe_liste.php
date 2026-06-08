<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Recettes</title>
    <link rel="stylesheet" href="vue/css/style.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="max-w-4xl mx-auto px-6 py-12">
        <div class="form-card rounded-[32px] p-10">
            <h1 class="text-3xl font-semibold text-center mb-2">Liste des Recettes</h1>
            
            <div class="overflow-x-auto">
                <table class="table-card min-w-full bg-transparent">
                    <thead class="bg-gray-200">
                        <tr>
                          
                            <th class="px-6 py-4 text-left uppercase text-xs font-medium text-gray-600">Title</th>
                            <th class="px-6 py-4 text-left uppercase text-xs font-medium text-gray-600">Description</th>
                            <th class="px-6 py-4 text-left uppercase text-xs font-medium text-gray-600">Created At</th>
                            <th class="px-6 py-4 text-left uppercase text-xs font-medium text-gray-600">File</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($recipes as $recipe): ?>
                        <tr class="hover:bg-gray-100 transition-colors duration-200">
                           
                            <td class="px-6 py-4 whitespace-nowrap text-gray-800"><?= htmlspecialchars($recipe->title) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-800"><?= htmlspecialchars($recipe->description) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-800"><?= htmlspecialchars($recipe->created_at) ?></td>
                            <td class="px-6 py-4 whitespace-nowrap text-gray-800"><a href="<?= htmlspecialchars($recipe->file) ?>" target="_blank">Voir l'image</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6 text-center">
            <a
                href="index.php"
                class="btn-green inline-block"
            >
                Retour
            </a>
        </div>
    </div>
</body>
</html>
