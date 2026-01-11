 <?= $filme->titulo; ?>
 <div class=" p-2 rounded border-stone-800 border-2 bg-stone-900">
     <div class="flex">
         <div class="w-1/3">imagem</div>
         <div class="space-y-1">
             <a href="filme?id=<?= $filme->id ?>" class="font-semibold hover:underline"><?= $filme->titulo ?></a>
             <div class="text-xs italic"><?= $filme->autor ?></div>
             <div class="text-xs italic">⭐⭐⭐⭐⭐(3 Avaliação)</div>
         </div>
     </div>
     <div class="text-sm mt-2">
         <?= $filme->descricao ?>
     </div>
 </div>