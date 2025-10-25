<?php

namespace App\Controllers\Admin;

use App\Models\AirModel;
use CodeIgniter\RESTful\ResourceController;

class AirController extends ResourceController
{
    protected $modelName = 'App\Models\AirModel';
    protected $format    = 'json';

    public function index()
    {
        date_default_timezone_set('Asia/Jakarta');
        $data = $this->model->orderBy('updated_at', 'DESC')->findAll(5);

        foreach ($data as &$row) {
            // Format tanggal ke ISO agar Chart.js bisa baca
            $row['updated_at'] = date('Y-m-d\TH:i:s', strtotime($row['updated_at']));
            // Tambahkan label kualitas TDS
            $row['kategori_tds'] = $this->getKategoriTds($row['tds']);
        }

        if ($this->request->isAJAX()) {
            return $this->respond($data);
        }
        return view('air/index', [
            'title' => "Monitoring Level Air Dalam Tangki Tandon Air | ESP8266 + Sensor Ultrasonik",
            'airData' => $data
        ]);
    }

    private function getKategoriTds($tds)
    {
        if ($tds < 300) {
            return 'Bersih 🟢';
        } elseif ($tds < 600) {
            return 'Layak 🟡';
        } else {
            return 'Keruh 🔴';
        }
    }

    public function kontrolRelay()
    {
        $latestData = $this->model->orderBy('updated_at', 'DESC')->first();

        $statusRelay = ($latestData['manual_control'] == 1) ? 
            $latestData['status_relay'] : $this->checkAutomaticControl($latestData);

        if ($latestData['manual_control'] == 0) {
            $this->model->update($latestData['id'], ['status_relay' => $statusRelay]);
        }
        return $this->respond([
            'status' => 'success',
            'status_relay' => $statusRelay ? 'ON' : 'OFF',
            'manual_control' => $latestData['manual_control']
        ]);
    }

    private function checkAutomaticControl($data)
    {
        $batas_max = 30; 
        $batas_min = 5; 

        if (!isset($data['status_relay'])) {
            $latestData = $this->model->orderBy('updated_at', 'DESC')->first();
            $data['status_relay'] = $latestData['status_relay'] ?? 0;
        }

        if ($data['ketinggian'] < $batas_min) {
            return 1; 
        } elseif ($data['ketinggian'] >= $batas_max) {
            return 0; 
        }
        return $data['status_relay'];
    }

    public function update($id = null)
    {
        $ketinggian = $this->request->getGet('ketinggian');
        $persentase = $this->request->getGet('persentase');
        $tds = $this->request->getGet('tds');

        $latestData = $this->model->orderBy('updated_at', 'DESC')->first();
        $manualControl = $latestData['manual_control'] ?? 0;
        $statusRelay = ($manualControl == 1) ? $latestData['status_relay'] : $this->checkAutomaticControl([
            'ketinggian' => $ketinggian,
            'status_relay' => $latestData['status_relay'] ?? 0
        ]);

        $data = [
            'ketinggian' => (float) $ketinggian,
            'persentase' => (float) $persentase,
            'tds' => (float) $tds,
            'updated_at' => date('Y-m-d H:i:s'),
            'status_relay' => $statusRelay,
            'manual_control' => $manualControl
        ];

        $dataLama = $this->model->orderBy('updated_at', 'ASC')->findAll(5);
        if (count($dataLama) < 5) {
            $this->model->insert($data);
        } else {
            $this->model->update($dataLama[0]['id'], $data);
        }
        return $this->respond(['status' => 200, 'message' => 'Data berhasil diperbarui']);
    }

    public function toggleManual()
    {
        $mode = $this->request->getGet('mode');
        $latestData = $this->model->orderBy('updated_at', 'DESC')->first();
        $updateData = ['manual_control' => (int)$mode];

        if ($mode == '1') {
            $updateData['status_relay'] = $latestData['status_relay'];
        }

        $this->model->update($latestData['id'], $updateData);

        return $this->respond([
            'status' => 'success',
            'message' => 'Mode ' . ($mode == '1' ? 'Manual' : 'Otomatis') . ' diaktifkan',
            'manual_control' => (int)$mode,
            'status_relay' => $updateData['status_relay'] ?? 'Tidak berubah'
        ]);
    }

    public function setRelay() 
    {
        $status = $this->request->getGet('status');

        $latestData = $this->model->orderBy('updated_at', 'DESC')->first();

        $status_relay = (int)$status;
        $this->model->update($latestData['id'], ['status_relay' => $status_relay]);

        return $this->respond([
            'status' => 'success',
            'message' => 'Relay berhasil ' . ($status_relay ? 'dinyalakan' : 'dimatikan'),
            'status_relay' => $status_relay
        ]);
    }
}