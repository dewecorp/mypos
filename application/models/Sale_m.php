<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Sale_m extends CI_Model {

    public function get_item_by_barcode($barcode)
    {
        $this->db->from('p_item');
        $this->db->where('barcode', $barcode);
        return $this->db->get();
    }

    public function search_items($q, $limit = 15)
    {
        $this->db->select('item_id, barcode, name, price, stock');
        $this->db->from('p_item');
        if($q !== '') {
            $this->db->group_start();
            $this->db->like('barcode', $q);
            $this->db->or_like('name', $q);
            $this->db->group_end();
        }
        $this->db->order_by('name', 'asc');
        $this->db->limit((int)$limit);
        return $this->db->get();
    }


    public function invoice_no()
    {
      $sql = "SELECT MAX(MID(invoice,9,4)) AS invoice_no
      FROM t_sale WHERE MID(invoice,3,6) = DATE_FORMAT(CURDATE(), '%y%m%d')";
      $query = $this->db->query($sql);
      if($query->num_rows() > 0) {
      	$row = $query->row();
      	$n = ((int)$row->invoice_no) + 1;
      	$no = sprintf("%',04d", $n);
      } else {
      	$no = "0001";
      }
      $invoice = "MP".date('ymd').$no;
      return $invoice;
    }
    public function add_sale($data)
    {
        $this->db->insert('t_sale', $data);
        return $this->db->insert_id();
    }

    public function add_sale_detail($data)
    {
        $this->db->insert_batch('t_sale_detail', $data);
    }

    public function get_sale($id)
    {
        $this->db->select('t_sale.*, user.name as user_name');
        $this->db->from('t_sale');
        $this->db->join('user', 'user.user_id = t_sale.user_id');
        $this->db->where('t_sale.sale_id', $id);
        return $this->db->get();
    }

    public function get_sale_details($id)
    {
        $this->db->select('t_sale_detail.*, p_item.barcode, p_item.name as item_name, p_item.stock');
        $this->db->from('t_sale_detail');
        $this->db->join('p_item', 'p_item.item_id = t_sale_detail.item_id');
        $this->db->where('t_sale_detail.sale_id', $id);
        return $this->db->get();
    }

    public function get_sales_by_period($start, $end)
    {
        $this->db->select('t_sale.sale_id, t_sale.invoice, t_sale.date, t_sale.final_price, user.name as user_name');
        $this->db->from('t_sale');
        $this->db->join('user', 'user.user_id = t_sale.user_id');
        $this->db->where('t_sale.date >=', $start);
        $this->db->where('t_sale.date <=', $end);
        $this->db->order_by('t_sale.date', 'desc');
        return $this->db->get();
    }

    public function get_sales_older_than($date)
    {
        $this->db->select('sale_id, invoice, date');
        $this->db->from('t_sale');
        $this->db->where('date <', $date);
        return $this->db->get();
    }

    public function sum_final_by_date($date)
    {
        $this->db->select_sum('final_price', 'total');
        $this->db->from('t_sale');
        $this->db->where('date', $date);
        $q = $this->db->get();
        $row = $q->row();
        return (int)($row ? $row->total : 0);
    }

    public function sum_final_by_period($start, $end)
    {
        $this->db->select_sum('final_price', 'total');
        $this->db->from('t_sale');
        $this->db->where('date >=', $start);
        $this->db->where('date <=', $end);
        $q = $this->db->get();
        $row = $q->row();
        return (int)($row ? $row->total : 0);
    }

    public function sum_final_total()
    {
        $this->db->select_sum('final_price', 'total');
        $this->db->from('t_sale');
        $q = $this->db->get();
        $row = $q->row();
        return (int)($row ? $row->total : 0);
    }

    public function get_daily_totals_last_days($days = 30)
    {
        $start = date('Y-m-d', strtotime("-{$days} days"));
        $this->db->select('date, SUM(final_price) as total');
        $this->db->from('t_sale');
        $this->db->where('date >=', $start);
        $this->db->group_by('date');
        $this->db->order_by('date', 'asc');
        return $this->db->get();
    }

    public function get_recent_sales($limit = 10)
    {
        $limit = (int)$limit;
        $this->db->select('t_sale.sale_id, t_sale.invoice, t_sale.date, t_sale.final_price, user.name as user_name');
        $this->db->from('t_sale');
        $this->db->join('user', 'user.user_id = t_sale.user_id');
        $this->db->order_by('t_sale.date', 'desc');
        $this->db->order_by('t_sale.sale_id', 'desc');
        $this->db->limit($limit);
        return $this->db->get();
    }
    public function get_sales_filtered($start = null, $end = null, $user_id = null, $q = '')
    {
        $this->db->select('t_sale.*, user.name as user_name,
            (SELECT COALESCE(SUM(d.qty),0) FROM t_sale_detail d WHERE d.sale_id = t_sale.sale_id) AS qty_total,
            (SELECT COUNT(*) FROM t_sale_detail d2 WHERE d2.sale_id = t_sale.sale_id) AS line_total', FALSE);
        $this->db->from('t_sale');
        $this->db->join('user', 'user.user_id = t_sale.user_id', 'left');
        if($start) { $this->db->where('t_sale.date >=', $start); }
        if($end) { $this->db->where('t_sale.date <=', $end); }
        if($user_id) { $this->db->where('t_sale.user_id', (int)$user_id); }
        if($q !== '') {
            $this->db->group_start();
            $this->db->like('t_sale.invoice', $q);
            $this->db->or_like('t_sale.note', $q);
            $this->db->group_end();
        }
        $this->db->order_by('t_sale.date', 'desc');
        $this->db->order_by('t_sale.sale_id', 'desc');
        return $this->db->get();
    }

    public function best_sellers($start, $end, $limit = 50)
    {
        $this->db->select('p_item.item_id, p_item.barcode, p_item.name, p_item.price, p_item.stock,
            COALESCE(SUM(d.qty),0) AS qty_sold, COALESCE(SUM(d.total),0) AS revenue', FALSE);
        $this->db->from('t_sale_detail d');
        $this->db->join('t_sale s', 's.sale_id = d.sale_id');
        $this->db->join('p_item', 'p_item.item_id = d.item_id');
        $this->db->where('s.date >=', $start);
        $this->db->where('s.date <=', $end);
        $this->db->group_by(['p_item.item_id', 'p_item.barcode', 'p_item.name', 'p_item.price', 'p_item.stock']);
        $this->db->order_by('qty_sold', 'desc');
        $this->db->order_by('revenue', 'desc');
        $this->db->limit((int)$limit);
        return $this->db->get();
    }

    public function count_sales_filtered($start = null, $end = null, $user_id = null, $q = '')
    {
        $this->db->from('t_sale');
        if($start) { $this->db->where('t_sale.date >=', $start); }
        if($end) { $this->db->where('t_sale.date <=', $end); }
        if($user_id) { $this->db->where('t_sale.user_id', (int)$user_id); }
        if($q !== '') {
            $this->db->group_start();
            $this->db->like('t_sale.invoice', $q);
            $this->db->or_like('t_sale.note', $q);
            $this->db->group_end();
        }
        return (int)$this->db->count_all_results();
    }

    public function update_sale($id,$data){ $this->db->where('sale_id',$id)->update('t_sale',$data); }
    public function delete_sale_detail($sale_id){ $this->db->where('sale_id',$sale_id)->delete('t_sale_detail'); }

}

