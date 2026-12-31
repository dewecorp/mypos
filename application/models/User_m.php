<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_m extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->ensure_photo();
    }

    private function ensure_photo()
    {
        if($this->db->table_exists('user')) {
            $fields = $this->db->query("SHOW COLUMNS FROM user")->result();
            $exists = false;
            foreach($fields as $f) { if($f->Field == 'photo') { $exists = true; break; } }
            if(!$exists) {
                $this->db->query("ALTER TABLE user ADD COLUMN photo VARCHAR(255) DEFAULT NULL");
            }
        }
    }

    public function login($post)
    {
        $row = $this->db->where('username', $post['username'])->get('user')->row();
        if(!$row) {
            return $this->db->where('user_id', 0)->get('user');
        }
        $plain = isset($post['password']) ? (string)$post['password'] : '';
        $stored = (string)$row->password;
        $ok = false;
        if(strlen($stored) === 40 && ctype_xdigit($stored)) {
            if(hash_equals($stored, sha1($plain))) {
                $ok = true;
                $this->db->where('user_id', $row->user_id)->update('user', ['password' => password_hash($plain, PASSWORD_DEFAULT)]);
            }
        } elseif(password_verify($plain, $stored)) {
            $ok = true;
            if(password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                $this->db->where('user_id', $row->user_id)->update('user', ['password' => password_hash($plain, PASSWORD_DEFAULT)]);
            }
        }
        if(!$ok) {
            return $this->db->where('user_id', 0)->get('user');
        }
        return $this->db->where('user_id', $row->user_id)->get('user');
    }

    public function get($id = null)
    {
        $this->db->from('user');
        if($id != null) {
            $this->db->where('user_id', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    public function add($post)
    {
        $params['name'] = $post['fullname'];
        $params['username'] = $post['username'];
        $params['password'] = password_hash((string)$post['password'], PASSWORD_DEFAULT);
        $params['photo'] = isset($post['photo']) && $post['photo'] ? $post['photo'] : null;
        $params['level'] = $post['level'];
        $this->db->insert('user', $params);
    }

    public function edit($post)
    {
        $params['name'] = $post['fullname'];
        $params['username'] = $post['username'];
        if(!empty($post['password'])) {
            $params['password'] = password_hash((string)$post['password'], PASSWORD_DEFAULT);
        }
        if(isset($post['photo']) && $post['photo']) {
            $params['photo'] = $post['photo'];
        }
        $params['level'] = $post['level'];
        $this->db->where('user_id', $post['user_id']);
        $this->db->update('user', $params);
    }

    public function del($id)
	{
       
        $data['row'] = $this->user_m->get($id);
        $this->db->where('user_id', $id);
        $this->db->delete('user');
    }

}
	