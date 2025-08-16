<div class="content">
    <h2><?= ($currentDeal->id) ? 'Редактирование сделки' : 'Создание новой сделки' ?></h2>
    
    <form action="index.php?menu=deals<?= ($currentDeal->id) ? '&id=' . $currentDeal->id : '' ?>" method="post">
        <div class="form-group">
            <label for="name">Наименование*</label>
            <input type="text" id="name" name="name" 
                   value="<?= htmlspecialchars($currentDeal->name ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <label for="amount">Сумма</label>
            <input type="number" id="amount" name="amount" step="0.01" 
                   value="<?= htmlspecialchars($currentDeal->amount ?? '') ?>">
        </div>
        
        <div class="form-group">
            <label for="contacts">Контакты</label>
            <select id="contacts" name="contacts[]" multiple>
                <?php 
                $allContacts = Contact::getAll($db);
                $selectedContacts = $currentDeal->contacts ? array_column($currentDeal->contacts, 'id') : [];
                foreach ($allContacts as $contactItem): ?>
                    <option value="<?= $contactItem->id ?>" <?= (in_array($contactItem->id, $selectedContacts)) ? 'selected' : '' ?>>
                        <?= htmlspecialchars(($contactItem->last_name ?? '') . ' ' . ($contactItem->first_name ?? '')) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="action-buttons">
            <button type="submit" name="save">Сохранить</button>
            <a href="index.php?menu=deals<?= ($currentDeal->id) ? '&id=' . $currentDeal->id : '' ?>" class="button">Отмена</a>
        </div>
    </form>
</div>