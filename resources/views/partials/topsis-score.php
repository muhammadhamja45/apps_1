<?php if (isset($ebook['topsis'])): ?>
    <p class="mt-2 text-xs font-medium text-navy-700">
        Ranking <?= (int) $ebook['topsis']['rank_position'] ?> · TOPSIS <?= format_number($ebook['topsis']['preference'], 6) ?>
    </p>
<?php endif; ?>
