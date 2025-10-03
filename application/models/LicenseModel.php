<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LicenseModel extends CI_Model {
    function __construct() {
        parent::__construct();
    }

    function verify($username, $license) {
		return array(
			'status' => 'success',
			'data' => (object)array(
				'username' => 'xxxxxxxx',
				'license' => 'license',
				'status' => 'verified',
				'message' => 'License verified successfully'
			)
		);
    }

    function auth($username, $license) {
        $this->load->database();
        $query = $this->db->get('config');
        $config = $query->row();

		$this->db->set('license_user', 'xxxxxxxx');
		$this->db->set('license_code', '******-xxxxxxxx-*******');
		$this->db->set('license_access_token', 'mock_access_token_' . time());
		$this->db->set('license_token_type', 'Bearer');
		$this->db->where('id', 1);
		$this->db->update('config');

		return array(
			'status' => 'success',
			'message' => 'License Code verified successfully!'
		);
    }

    function licence() {
        $this->load->database();
        $query = $this->db->get('config');
        $config = $query->row();

		return array(
			'status' => 'success',
			'data' => (object)array(
				'item_name' => 'Doooo',
				'license_provider' => 'envato',
				'license' => 'Regular License',
				'purchased_at' => date('Y-m-d H:i:s'),
				'status' => 'active',
				'update' => (object)array(
					'version_code' => '2.9.5',
					'version_name' => 'Latest Version',
					'release_date' => date('Y-m-d')
				),
				'license' => (object)array(
					'username' => 'xxxxxxxx',
					'code' => '******-xxxxxxxx-*******',
					'status' => 'valid'
				)
			)
		);
    }
}