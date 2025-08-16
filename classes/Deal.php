<?php
class Deal {
    private $db;
    
    public $id;
    public $name;
    public $amount;
    public $contacts = [];

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function load($id) {
        $stmt = $this->db->query("SELECT * FROM deals WHERE id = ?", [$id]);
        $row = $stmt->fetch();
        
        if ($row) {
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->amount = $row['amount'];
            
            $stmt = $this->db->query("
                SELECT c.id, c.first_name, c.last_name 
                FROM contacts c
                JOIN contact_deal cd ON c.id = cd.contact_id
                WHERE cd.deal_id = ?
            ", [$this->id]);
            
            $this->contacts = $stmt->fetchAll();
            return true;
        }
        
        return false;
    }

    public function save() {
        $params = [
            $this->name,
            $this->amount
        ];
        
        if ($this->id) {
            $this->db->query(
                "UPDATE deals SET name = ?, amount = ? WHERE id = ?",
                array_merge($params, [$this->id])
            );
            
            $this->db->query("DELETE FROM contact_deal WHERE deal_id = ?", [$this->id]);
        } else {
            $this->db->query(
                "INSERT INTO deals (name, amount) VALUES (?, ?)",
                $params
            );
            $this->id = $this->db->getInsertId();
        }
        
        if (!empty($this->contacts)) {
            $values = [];
            foreach ($this->contacts as $contactId) {
                $values[] = "(?, {$this->id})";
            }
            
            $sql = "INSERT INTO contact_deal (contact_id, deal_id) VALUES " . implode(', ', $values);
            $this->db->query($sql, $this->contacts);
        }
        
        return true;
    }

    public function delete() {
        if ($this->id) {
            $this->db->query("DELETE FROM deals WHERE id = ?", [$this->id]);
            return true;
        }
        return false;
    }

    public static function getAll(Database $db) {
        $stmt = $db->query("SELECT * FROM deals ORDER BY name");
        $deals = [];
        
        while ($row = $stmt->fetch()) {
            $deal = new Deal($db);
            $deal->id = $row['id'];
            $deal->name = $row['name'];
            $deal->amount = $row['amount'];
            $deals[] = $deal;
        }
        
        return $deals;
    }
}