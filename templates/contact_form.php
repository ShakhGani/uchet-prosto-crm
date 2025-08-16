<div class="content">
    <h2><?= ($currentContact->id) ? 'Редактирование контакта' : 'Создание нового контакта' ?></h2>
    
    <form action="index.php?menu=contacts<?= ($currentContact->id) ? '&id=' . $currentContact->id : '' ?>" method="post">
        <div class="form-group">
            <label for="first_name">Имя*</label>
            <input type="text" id="first_name" name="first_name" 
                   value="<?= htmlspecialchars($currentContact->first_name ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <label for="last_name">Фамилия*</label>
            <input type="text" id="last_name" name="last_name" 
                   value="<?= htmlspecialchars($currentContact->last_name ?? '') ?>" required>
        </div>
        
        <div class="form-group">
            <label for="deals">Сделки</label>
            <select id="deals" name="deals[]" multiple>
                <?php 
                $allDeals = Deal::getAll($db);
                $selectedDeals = $currentContact->deals ? array_column($currentContact->deals, 'id') : [];
                foreach ($allDeals as $dealItem): ?>
                    <option value="<?= $dealItem->id ?>" <?= (in_array($dealItem->id, $selectedDeals)) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dealItem->name ?? '') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="action-buttons">
            <button type="submit" name="save">Сохранить</button>
            <a href="index.php?menu=contacts<?= ($currentContact->id) ? '&id=' . $currentContact->id : '' ?>" class="button">Отмена</a>
        </div>
    </form>
</div>