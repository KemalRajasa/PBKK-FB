<?php if ($errors = session('errors')): ?>
    <ul class="errors" role="alert">
        <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach ?>
    </ul>
<?php endif ?>
