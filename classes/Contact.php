<?php
class Contact {
    private $db;
    
    public $id;
    public $first_name;
    public $last_name;
    public $deals = [];

    public function __construct(Database $db) {
        $this->db = $db;
        $this->id = null;
        $this->first_name = '';
        $this->last_name = '';
        $this->deals = [];
    }

    public function load($id) {
        if (empty($id)) {
            return false;
        }

        $stmt = $this->db->query("SELECT * FROM contacts WHERE id = ?", [$id]);
        $row = $stmt->fetch();
        
        if ($row) {
            $this->id = $row['id'];
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            
            $stmt = $this->db->query("
                SELECT d.id, d.name 
                FROM deals d
                JOIN contact_deal cd ON d.id = cd.deal_id
                WHERE cd.contact_id = ?
            ", [$this->id]);
            
            $this->deals = $stmt->fetchAll();
            return true;
        }
        
        return false;
    }

    public function save() {
        $params = [
            $this->first_name,
            $this->last_name
        ];
        
        if ($this->id) {
            $this->db->query(
                "UPDATE contacts SET first_name = ?, last_name = ? WHERE id = ?",
                array_merge($params, [$this->id])
            );
            
            $this->db->query("DELETE FROM contact_deal WHERE contact_id = ?", [$this->id]);
        } else {
            $this->db->query(
                "INSERT INTO contacts (first_name, last_name) VALUES (?, ?)",
                $params
            );
            $this->id = $this->db->getInsertId();
        }
        
        if (!empty($this->deals)) {
            $values = [];
            foreach ($this->deals as $dealId) {
                $values[] = "({$this->id}, ?)";
            }
            
            $sql = "INSERT INTO contact_deal (contact_id, deal_id) VALUES " . implode(', ', $values);
            $this->db->query($sql, $this->deals);
        }
        
        return true;
    }

    public function delete() {
        if ($this->id) {
            $this->db->query("DELETE FROM contacts WHERE id = ?", [$this->id]);
            return true;
        }
        return false;
    }

    public static function getAll(Database $db) {
        $stmt = $db->query("SELECT * FROM contacts ORDER BY last_name, first_name");
        $contacts = [];
        
        while ($row = $stmt->fetch()) {
            $contact = new Contact($db);
            $contact->id = $row['id'];
            $contact->first_name = $row['first_name'];
            $contact->last_name = $row['last_name'];
            $contacts[] = $contact;
        }
        
        return $contacts;
    }
}