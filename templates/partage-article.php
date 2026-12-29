<?php
// Partage en un tap. Variables attendues : $partageUrl (URL absolue), $partageTitre.
$pu = rawurlencode($partageUrl);
$pt = rawurlencode($partageTitre);
$btn = 'border border-gray-600 hover:border-green-500 text-gray-200 hover:text-green-400 text-sm font-semibold px-4 py-2.5 rounded transition-colors';
?>
<aside class="mt-10" aria-label="Partager cet article">
    <p class="text-gray-400 text-xs font-semibold uppercase tracking-wider mb-3">Partager cet article</p>
    <div class="flex flex-wrap gap-2">
        <a class="<?= $btn ?>" href="https://www.facebook.com/sharer/sharer.php?u=<?= $pu ?>" target="_blank" rel="nofollow noopener noreferrer">Facebook</a>
        <a class="<?= $btn ?>" href="https://twitter.com/intent/tweet?url=<?= $pu ?>&amp;text=<?= $pt ?>" target="_blank" rel="nofollow noopener noreferrer">X</a>
        <a class="<?= $btn ?>" href="https://wa.me/?text=<?= $pt ?>%20<?= $pu ?>" target="_blank" rel="nofollow noopener noreferrer">WhatsApp</a>
        <button type="button" class="<?= $btn ?>" id="fp-copier-lien" data-url="<?= htmlspecialchars($partageUrl) ?>">Copier le lien</button>
    </div>
    <p id="fp-copie-ok" class="text-green-400 text-xs mt-2 hidden" role="status">Lien copié</p>
    <script>
    (function(){
        var b=document.getElementById('fp-copier-lien'),ok=document.getElementById('fp-copie-ok');
        if(!b)return;
        b.addEventListener('click',function(){
            var u=b.getAttribute('data-url');
            var fin=function(){ok.classList.remove('hidden');setTimeout(function(){ok.classList.add('hidden');},2500);};
            if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(u).then(fin,function(){window.prompt('Copiez le lien :',u);});}
            else{window.prompt('Copiez le lien :',u);}
        });
    })();
    </script>
</aside>
