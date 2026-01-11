<form class="w-full flex space-x-2 mt-6">
    <input
        type="text"
        class="border-stone-800 border-2 rounded-md bg-stone-900 text-sm focus:outline-none px-2 py-1"
        placeholder="Pesquisar..." />
    <button type="submit"> 🔍 Pesquisar</button>
</form>
<!-- --------------- Lista de filmes ---------------- -->
<section class="grid gap-4 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($filmes as $filme): ?>
        <div class=" p-2 rounded border-stone-800 border-2 bg-stone-900">
            <div class="flex">
                <div class="w-1/3">imagem</div>
                <div class="space-y-1">
                    <a href="/filme?id=<?= $filme->id ?>" class="font-semibold hover:underline"><?= $filme->titulo ?></a>
                    <div class="text-xs italic"><?= $filme->autor ?></div>
                    <div class="text-xs italic">⭐⭐⭐⭐⭐(3 Avaliação)</div>
                </div>
            </div>
            <div class="text-sm mt-2">
                <?= $filme->descricao ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>