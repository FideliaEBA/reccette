<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Recette</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="vue/css/style.css">
</head>
<body class="bg-slate-50 text-slate-900">
    <div class="max-w-3xl mx-auto px-6 py-12">
        <div class="form-card rounded-[32px] p-10">
            <h1 class="text-3xl font-semibold text-center mb-3">Formulaire de Recette</h1>
           
            <?php if ($errors): ?>
                <div class="bg-pink-100 text-pink-800 p-5 rounded-lg mb-5">
                    <ul class="list-disc list-inside">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php elseif (isset($_GET['success'])): ?>
                <div class="bg-blue-100 text-green-800 p-5 rounded-lg mb-5">
                    Recette ajoutée avec succès !
                </div>
            <?php endif; ?>

            <form id="studentForm" method="POST" enctype="multipart/form-data" novalidate>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block mb-2 font-medium text-gray-700">Titre</label>
                        <input
                            type="text"
                            name="title"
                            value="<?= htmlspecialchars($title ?? '') ?>"
                            class="w-full p-3 rounded-lg bg-white border border-gray-300 text-gray-800 focus:ring-2 focus:ring-green-300 <?php if(isset($errors['title'])) echo 'invalid'; ?>"
                            required
                            minlength="2"
                        >
                    </div>
                    <div>
                        <label for="description" class="block mb-2 font-medium text-gray-700">Description</label>
                        <textarea
                            name="description"
                            class="w-full p-3 rounded-lg bg-white border border-gray-300 text-gray-800 focus:ring-2 focus:ring-green-300 <?php if(isset($errors['description'])) echo 'invalid'; ?>"
                            required
                            minlength="10"
                        ><?= htmlspecialchars($description ?? '') ?></textarea>
                    </div>
                </div>
                <div class="mt-6">
                    <label for="file" class="block mb-2 font-medium text-gray-700">Image</label>
                    <input
                        type="file"
                        name="file"
                        class="w-full p-3 rounded-lg bg-white border border-gray-300 text-gray-800 focus:ring-2 focus:ring-green-300 <?php if(isset($errors['file'])) echo 'invalid'; ?>"
                        required
                    >
                </div>

                <div class="mt-8 text-center">
                    <button
                        type="submit"
                        class="btn-green"
                    >
                        Enregistrer
                    </button>
                    <a
                        href="index.php?action=liste"
                        class="btn-green inline-block ml-4"
                    >
                        Voir Enrégistrement
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('studentForm').addEventListener('submit', function(e) {
            let valid = true;
            ['title','description','file'].forEach(name => {
                const el = this[name];
                if (!el.value || !el.value.trim()) {
                    valid = false;
                    el.classList.add('invalid');
                } else {
                    el.classList.remove('invalid');
                }
            });
            if (!valid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
