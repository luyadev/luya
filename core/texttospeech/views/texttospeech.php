<?php

/**
 * @var string $id The widget id.
 * @var string $containerClass The class of the button wrapper div.
 * @var string $buttonClass The class each button receives.
 * @var int $buttonSize The size of the buttons, in pixel.
 * @var array $buttons The button configurations with the keys label, id and content.
 */
?>
<div id="<?= $id; ?>" class="<?= $containerClass; ?>">
<?php foreach ($buttons as $btn): ?>
    <button type="button" style="height:<?= $buttonSize; ?>px; width:<?= $buttonSize; ?>px;" class="<?= $buttonClass; ?> <?= $buttonClass; ?>-<?= $btn['id']; ?>" id="<?= $btn['id']; ?>"><?= $btn['content']; ?></button>
<?php endforeach; ?>
</div>