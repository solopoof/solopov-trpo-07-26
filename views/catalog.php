<h1>Каталог</h1>
<div class="products">
<?php foreach ($items as $item): ?>
<article class="card"><h2><?= e($item['name']) ?></h2><p><?= number_format($item['price'], 0, ',', ' ') ?> ₽</p></article>
<?php endforeach; ?>
</div>
