<div class="list">
    <div class="action-buttons">
        <a href="index.php?menu=contacts&action=create" class="button">Создать контакт</a>
    </div>
    <?php foreach ($contacts as $contactItem): ?>
        <div class="list-item <?= ($selectedId == $contactItem->id) ? 'active' : '' ?>">
            <a href="index.php?menu=contacts&id=<?= $contactItem->id ?>" style="text-decoration: none; color: inherit;">
                <?= htmlspecialchars($contactItem->first_name . ' ' . $contactItem->last_name) ?>
            </a>
        </div>
    <?php endforeach; ?>
</div>