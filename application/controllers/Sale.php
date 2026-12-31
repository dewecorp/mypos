<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sale extends CI_Controller {
	function __construct()
		{
				parent::__construct();
				check_not_login();
				$this->load->model('sale_m');
				$this->load->model('item_m');
		}

	public function index()
	{
		$this->load->model('setting_m');
		$items = $this->item_m->get()->result();
		$setting = $this->setting_m->get();
		$data = array(
			'invoice' => $this->sale_m->invoice_no(),
			'items' => $items,
			'discount_enabled' => isset($setting->enable_discount) ? (int)$setting->enable_discount : 0,
			'auto_discount_percent' => isset($setting->auto_discount_percent) ? (float)$setting->auto_discount_percent : 0,
		);
		$this->template->load('template', 'transaction/sale/sale_form', $data);
	}

	public function get_item()
	{
		$barcode = $this->input->get('barcode', TRUE);
		$q = $this->sale_m->get_item_by_barcode($barcode);
		if($q->num_rows() > 0) {
			$row = $q->row();
			echo json_encode([
				'success' => true,
				'item_id' => $row->item_id,
				'barcode' => $row->barcode,
				'name' => $row->name,
				'price' => (int)$row->price,
				'stock' => (int)$row->stock
			]);
		} else {
			echo json_encode(['success' => false]);
		}
	}



	public function process()
	{
		$post = $this->input->post(NULL, TRUE);
		$items = isset($post['items']) ? json_decode($post['items'], true) : [];
		if(empty($items)) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(['success' => false, 'message' => 'Item kosong']));
			return;
		}
		// Validasi stok server-side
		foreach($items as $it) {
			$row = $this->item_m->get((int)$it['item_id'])->row();
			if(!$row) {
				$this->output->set_content_type('application/json')
					->set_output(json_encode(['success' => false, 'message' => 'Item tidak ditemukan']));
				return;
			}
		}
		$header = [
			'invoice' => $post['invoice'],
			'total_price' => (int)$post['sub_total'],
			'discount' => (int)$post['discount'],
			'final_price' => (int)$post['grand_total'],
			'cash' => (int)$post['cash'],
			'remaining' => (int)$post['change'],
			'note' => $post['note'],
			'date' => $post['date'],
			'user_id' => $this->session->userdata('userid'),
		];
		$this->db->trans_start();
		$sale_id = $this->sale_m->add_sale($header);
		$detail = [];
		foreach($items as $it) {
			$detail[] = [
				'sale_id' => $sale_id,
				'item_id' => (int)$it['item_id'],
				'price' => (int)$it['price'],
				'qty' => (int)$it['qty'],
				'discount' => (int)$it['discount'],
				'total' => (int)$it['total'],
			];
		}
		$this->sale_m->add_sale_detail($detail);
		$this->db->trans_complete();
		if($this->db->trans_status()) {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(['success' => true, 'sale_id' => $sale_id, 'invoice' => $header['invoice'], 'next_invoice' => $this->sale_m->invoice_no()]));
			$this->fungsi->log_activity('create', 'sale', $sale_id, 'Transaksi '.$header['invoice']);
		} else {
			$this->output
				->set_content_type('application/json')
				->set_output(json_encode(['success' => false, 'message' => 'Gagal simpan transaksi']));
		}
	}

	public function invoice($sale_id)
	{
		$header = $this->sale_m->get_sale($sale_id)->row();
		$details = $this->sale_m->get_sale_details($sale_id)->result();
		$this->load->view('transaction/sale/invoice', ['header' => $header, 'details' => $details]);
	}

	public function cetak($sale_id) {
		$this->invoice($sale_id);
	}

	public function cetak_struk($sale_id) {
		$header = $this->sale_m->get_sale($sale_id)->row();
		$details = $this->sale_m->get_sale_details($sale_id)->result();
		$this->load->view('transaction/sale/struk_print', ['header' => $header, 'details' => $details]);
	}

	public function report()
	{
		$start = $this->input->get('start', TRUE) ?: date('Y-m-01');
		$end = $this->input->get('end', TRUE) ?: date('Y-m-d');
		$data = $this->sale_m->get_sales_by_period($start, $end)->result();
		$this->template->load('template', 'transaction/sale/report', ['rows' => $data, 'start' => $start, 'end' => $end]);
	}

	public function history()
	{
		$this->load->model('user_m');
		$start = $this->input->get('start', TRUE) ?: date('Y-m-01');
		$end = $this->input->get('end', TRUE) ?: date('Y-m-d');
		$user_id = (int)$this->input->get('user_id', TRUE);
		$q = trim((string)$this->input->get('q', TRUE));
		$rows = $this->sale_m->get_sales_filtered($start, $end, $user_id ?: null, $q)->result();
		$data = [
			'rows' => $rows,
			'start' => $start,
			'end' => $end,
			'user_id' => $user_id,
			'q' => $q,
			'users' => $this->user_m->get()->result(),
		];
		$this->template->load('template', 'transaction/sale/history', $data);
	}

	public function best_seller()
	{
		$start = $this->input->get('start', TRUE) ?: date('Y-m-01');
		$end = $this->input->get('end', TRUE) ?: date('Y-m-d');
		$rows = $this->sale_m->best_sellers($start, $end, 100)->result();
		$qty_total = 0;
		$revenue_total = 0;
		foreach($rows as $r) {
			$qty_total += (int)$r->qty_sold;
			$revenue_total += (int)$r->revenue;
		}
		$data = [
			'rows' => $rows,
			'start' => $start,
			'end' => $end,
			'qty_total' => $qty_total,
			'revenue_total' => $revenue_total,
			'trx_total' => $this->sale_m->count_sales_filtered($start, $end),
		];
		$this->template->load('template', 'transaction/sale/best_seller', $data);
	}

	public function delete($sale_id)
	{
		require_admin();
		$header = $this->sale_m->get_sale($sale_id)->row();
		if(!$header) { show_404(); return; }
		$this->db->trans_start();
		$this->db->where('sale_id', $sale_id)->delete('t_sale_detail');
		$this->db->where('sale_id', $sale_id)->delete('t_sale');
		$this->db->trans_complete();
		$back = $this->input->get('from', TRUE) === 'history' ? 'sale/history' : 'sale/report';
		if($this->db->trans_status()) {
			$this->session->set_flashdata('success', 'Transaksi dihapus');
			$this->fungsi->log_activity('delete', 'sale', $sale_id, 'Hapus transaksi '.$header->invoice);
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus transaksi');
		}
		redirect($back);
	}

	public function delete_bulk()
	{
		require_admin();
		// Support ids sent as array ids[] or ids
		$ids = $this->input->post('ids');
		if($ids === NULL) { $ids = $this->input->post('ids[]'); }
		if(is_string($ids)) { $ids = explode(',', $ids); }
		if(!is_array($ids)) { $ids = []; }
		$normalized = [];
		foreach($ids as $sid) {
			$sid = is_string($sid) ? trim($sid) : $sid;
			$normalized[] = (int)$sid;
		}
		$ids = $normalized;
		if(empty($ids)) {
			$this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'IDs kosong']));
			return;
		}
		$this->db->trans_start();
		$deleted = 0;
		foreach($ids as $sale_id) {
			$header = $this->sale_m->get_sale($sale_id)->row();
			if(!$header) { continue; }
			$this->db->where('sale_id', $sale_id)->delete('t_sale_detail');
			$this->db->where('sale_id', $sale_id)->delete('t_sale');
			$deleted++;
		}
		$this->db->trans_complete();
		$ok = $this->db->trans_status() && $deleted > 0;
		$response = $ok ? ['success' => true, 'deleted' => $deleted] : ['success' => false, 'message' => 'Tidak ada data dihapus'];
		if($ok) { $this->fungsi->log_activity('delete', 'sale', null, 'Hapus '.$deleted.' transaksi'); }
		$this->output->set_content_type('application/json')->set_output(json_encode($response));
	}

	public function delete_one()
	{
		require_admin();
		$id = (int)$this->input->post('id');
		if(!$id) {
			$this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'ID tidak valid']));
			return;
		}
		$header = $this->sale_m->get_sale($id)->row();
		if(!$header) {
			$this->output->set_content_type('application/json')->set_output(json_encode(['success' => false, 'message' => 'Data tidak ditemukan']));
			return;
		}
		$this->db->trans_start();
		$this->db->where('sale_id', $id)->delete('t_sale_detail');
		$this->db->where('sale_id', $id)->delete('t_sale');
		$this->db->trans_complete();
		$ok = $this->db->trans_status();
		$this->output->set_content_type('application/json')->set_output(json_encode($ok ? ['success' => true] : ['success' => false, 'message' => 'Gagal menghapus']));
	}

    public function purge_older_than_days($days = 30)
	{
		require_admin();
		$days = (int)$days;
		if($days <= 0) $days = 30;
		$cutoff = date('Y-m-d', strtotime("-{$days} days"));

		$this->db->trans_start();
		$sales = $this->sale_m->get_sales_older_than($cutoff)->result();
		foreach($sales as $row) {
			$this->db->where('sale_id', $row->sale_id)->delete('t_sale_detail');
			$this->db->where('sale_id', $row->sale_id)->delete('t_sale');
		}
		$this->db->trans_complete();

		if($this->input->is_ajax_request()) {
			$this->output->set_content_type('application/json')->set_output(json_encode(['success' => $this->db->trans_status(), 'cutoff' => $cutoff, 'deleted_sales' => count($sales)]));
			return;
		}
		if($this->db->trans_status()) {
			$this->session->set_flashdata('success', 'Data transaksi dan stok lebih lama dari '.$days.' hari telah dihapus');
		} else {
			$this->session->set_flashdata('error', 'Gagal menghapus data lama');
		}
		redirect('sale/report');
	}
	
	public function check_price()
	{
		$this->output->set_content_type('application/json');
		$barcode = trim((string)$this->input->get('barcode', TRUE));
		if($barcode === ''){ echo json_encode(['success'=>false,'message'=>'Barcode kosong']); return; }
		$q = $this->sale_m->get_item_by_barcode($barcode);
		if($q->num_rows() > 0) {
			$row = $q->row();
			echo json_encode(['success'=>true,'item_id'=>(int)$row->item_id,'barcode'=>$row->barcode,'name'=>$row->name,'price'=>(int)$row->price,'stock'=>(int)$row->stock]);
		} else {
			echo json_encode(['success'=>false,'message'=>'Barcode tidak ditemukan']);
		}
	}
	public function search_items()
	{
		$q = trim((string)$this->input->get('q', TRUE));
		$rows = $this->sale_m->search_items($q, 15)->result();
		$data = [];
		foreach($rows as $row) {
			$data[] = [
				'item_id' => (int)$row->item_id,
				'barcode' => $row->barcode,
				'name' => $row->name,
				'price' => (int)$row->price,
				'stock' => (int)$row->stock,
			];
		}
		$this->output->set_content_type('application/json')->set_output(json_encode(['success'=>true,'data'=>$data]));
	}

    public function get_recent_sales()
	{
		$limit = $this->input->get('limit', TRUE) ?: 10;
		$limit = (int)$limit;
		if($limit > 50) $limit = 50;
		$data = $this->sale_m->get_recent_sales($limit)->result();
		$this->output->set_content_type('application/json')->set_output(json_encode(['data'=>$data]));
	}
	public function get_sale_json($sale_id)
	{
		$sale_id=(int)$sale_id;
		$h=$this->sale_m->get_sale($sale_id)->row();
		if(!$h){ $this->output->set_content_type('application/json')->set_output(json_encode(['success'=>false,'message'=>'Transaksi tidak ditemukan'])); return; }
		$d=$this->sale_m->get_sale_details($sale_id)->result();
		$this->output->set_content_type('application/json')->set_output(json_encode(['success'=>true,'header'=>$h,'details'=>$d]));
	}
	public function update($sale_id)
	{
		require_admin();
		$sale_id=(int)$sale_id;
		$h=$this->sale_m->get_sale($sale_id)->row();
		if(!$h){ $this->output->set_content_type('application/json')->set_output(json_encode(['success'=>false,'message'=>'Transaksi tidak ditemukan'])); return; }
		$post=$this->input->post(NULL,TRUE);
		$items=isset($post['items'])?json_decode($post['items'],true):[];
		if(empty($items)){ $this->output->set_content_type('application/json')->set_output(json_encode(['success'=>false,'message'=>'Item kosong'])); return; }
		foreach($items as $it){ if(!$this->item_m->get((int)$it['item_id'])->row()){ $this->output->set_content_type('application/json')->set_output(json_encode(['success'=>false,'message'=>'Item tidak ditemukan'])); return; } }
		$header=['total_price'=>(int)$post['sub_total'],'discount'=>(int)$post['discount'],'final_price'=>(int)$post['grand_total'],'cash'=>(int)$post['cash'],'remaining'=>(int)$post['change'],'note'=>$post['note'],'date'=>$post['date']];
		$this->db->trans_start();
		$this->sale_m->update_sale($sale_id,$header);
		$this->sale_m->delete_sale_detail($sale_id);
		$detail=[];
		foreach($items as $it){ $detail[]=['sale_id'=>$sale_id,'item_id'=>(int)$it['item_id'],'price'=>(int)$it['price'],'qty'=>(int)$it['qty'],'discount'=>(int)$it['discount'],'total'=>(int)$it['total']]; }
		if(!empty($detail)) $this->sale_m->add_sale_detail($detail);
		$this->db->trans_complete();
		if($this->db->trans_status()){ $this->fungsi->log_activity('update','sale',$sale_id,'Edit transaksi '.$h->invoice); $this->output->set_content_type('application/json')->set_output(json_encode(['success'=>true])); } else { $this->output->set_content_type('application/json')->set_output(json_encode(['success'=>false,'message'=>'Gagal update'])); }
	}
	}
