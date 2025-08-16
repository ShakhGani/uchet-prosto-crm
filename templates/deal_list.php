<div class="list">
    <div class="action-buttons">
        <a href="index.php?menu=deals&action=create" class="button">Создать сделку</a>
    </div>
    <?php foreach ($deals as $dealItem): ?>
        <div class="list-item <?= ($selectedId == $dealItem->id) ? 'active' : '' ?>">
            <a href="index.php?menu=deals&id=<?= $dealItem->id ?>" style="text-decoration: none; color: inherit;">
                <?= htmlspecialchars($dealItem->name) ?>
            </a>
        </div>
    <?php endforeach; ?>
</div>