<?php

/** @var \Test\Equipment\Install\InstallSummary $summary */
?>
<p>На тестовой сделке 3 записи. Удаление модуля удаляет эту сделку, смарт-процесс и HL-блок.</p>
<ul>
    <li>HL-блок «Оборудование», ID <?= (int)$summary->hlId ?>
        <?php if ($summary->hlUrl !== ''): ?>
            — <a href="<?= htmlspecialcharsbx($summary->hlUrl) ?>">записи</a>
        <?php endif; ?>
    </li>
    <li>Сделка, ID <?= (int)$summary->dealId ?>
        <?php if ($summary->dealUrl !== ''): ?>
            — <a href="<?= htmlspecialcharsbx($summary->dealUrl) ?>" target="_blank">карточка</a>
        <?php endif; ?>
    </li>
    <li>Смарт-процесс <?= (int)$summary->entityTypeId ?>, элемент <?= (int)$summary->itemId ?>
        <?php if ($summary->itemUrl !== ''): ?>
            — <a href="<?= htmlspecialcharsbx($summary->itemUrl) ?>" target="_blank">карточка элемента</a>
        <?php endif; ?>
    </li>
</ul>
<p>Под полем «Клиент» число оборудования. Жёлтым блок подсвечен только у пользователя с ID 5.</p>
