<div class="content">
    <h2>Контакт: <?= htmlspecialchars(($currentContact->last_name ?? '') . ' ' . ($currentContact->first_name ?? '')) ?></h2>
    
    <table>
        <tr>
            <th>Поле</th>
            <th>Значение</th>
        </tr>
        <tr>
            <td>id контакта</td>
            <td><?= $currentContact->id ?></td>
        </tr>
        <tr>
            <td>Имя</td>
            <td><?= htmlspecialchars($currentContact->first_name ?? '') ?></td>
        </tr>
        <tr>
            <td>Фамилия</td>
            <td><?= htmlspecialchars($currentContact->last_name ?? '') ?></td>
        </tr>
        <tr>
            <td>Сделки</td>
            <td>
                <?php if (!empty($currentContact->deals)): ?>
                    <table>
                        <?php foreach ($currentContact->deals as $deal): ?>
                            <tr>
                                <td>id сделки: <?= $deal['id'] ?></td>
                                <td>
                                    <a href="index.php?menu=deals&id=<?= $deal['id'] ?>">
                                        <?= htmlspecialchars($deal['name'] ?? '') ?>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    Нет связанных сделок
                <?php endif; ?>
            </td>
        </tr>
    </table>
    
    <div class="action-buttons">
        <a href="index.php?menu=contacts&id=<?= $currentContact->id ?>&action=edit" class="button">Редактировать</a>
        <a href="index.php?menu=contacts&id=<?= $currentContact->id ?>&action=delete" class="button delete" onclick="return confirm('Вы уверены?')">Удалить</a>
    </div>
</div>