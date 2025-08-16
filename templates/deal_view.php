<div class="content">
    <h2>Сделка: <?= htmlspecialchars($currentDeal->name ?? '') ?></h2>
    
    <table>
        <tr>
            <th>Поле</th>
            <th>Значение</th>
        </tr>
        <tr>
            <td>id сделки</td>
            <td><?= $currentDeal->id ?></td>
        </tr>
        <tr>
            <td>Наименование</td>
            <td><?= htmlspecialchars($currentDeal->name ?? '') ?></td>
        </tr>
        <tr>
            <td>Сумма</td>
            <td><?= $currentDeal->amount ?></td>
        </tr>
        <tr>
            <td>Контакты</td>
            <td>
                <?php if (!empty($currentDeal->contacts)): ?>
                    <table>
                        <?php foreach ($currentDeal->contacts as $contact): ?>
                            <tr>
                                <td>id контакта: <?= $contact['id'] ?></td>
                                <td>
                                    <a href="index.php?menu=contacts&id=<?= $contact['id'] ?>">
                                        <?= htmlspecialchars(($contact['last_name'] ?? '') . ' ' . ($contact['first_name'] ?? '')) ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    Нет связанных контактов
                <?php endif; ?>
            </td>
        </tr>
    </table>
    
    <div class="action-buttons">
        <a href="index.php?menu=deals&id=<?= $currentDeal->id ?>&action=edit" class="button">Редактировать</a>
        <a href="index.php?menu=deals&id=<?= $currentDeal->id ?>&action=delete" class="button delete" onclick="return confirm('Вы уверены?')">Удалить</a>
    </div>
</div>