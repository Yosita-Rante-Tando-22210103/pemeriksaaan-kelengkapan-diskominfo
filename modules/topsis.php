<?php

class TOPSIS {
    private $db;
    private $kriteria;

    public function __construct($db) {
        $this->db = $db;
        $this->loadKriteria();
    }

    private function loadKriteria() {
        $stmt = $this->db->query("SELECT * FROM master_kriteria_topsis ORDER BY kode_kriteria");
        $this->kriteria = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function calculate($permohonan_ids = null) {
        if ($permohonan_ids === null) {
            $stmt = $this->db->query("SELECT id FROM permohonan WHERE status IN ('verifikasi', 'baru')");
            $permohonan_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        }

        if (empty($permohonan_ids)) {
            return ['success' => false, 'message' => 'Tidak ada data permohonan untuk diproses'];
        }

        $bobot = [];
        foreach ($this->kriteria as $k) {
            $bobot[$k['kode_kriteria']] = [
                'value' => $k['bobot'],
                'type' => $k['tipe']
            ];
        }

        $stmt = $this->db->prepare("
            INSERT INTO topsis_run (w1, w2, w3, w4, w5, catatan)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $bobot['K1']['value'],
            $bobot['K2']['value'],
            $bobot['K3']['value'],
            $bobot['K4']['value'],
            $bobot['K5']['value'],
            'Run otomatis untuk ' . count($permohonan_ids) . ' permohonan'
        ]);
        $run_id = $this->db->lastInsertId();

        $matrix = [];
        foreach ($permohonan_ids as $p_id) {
            $data = $this->getPermohonanData($p_id);
            if ($data) {
                $matrix[$p_id] = $data;
            }
        }

        if (empty($matrix)) {
            return ['success' => false, 'message' => 'Tidak ada data valid untuk diproses'];
        }

        $normalized = $this->normalize($matrix);

        $weighted = $this->applyWeight($normalized, $bobot);

        $ideal = $this->getIdealSolution($weighted, $bobot);

        $distances = $this->calculateDistances($weighted, $ideal);

        $scores = $this->calculateScores($distances);

        arsort($scores);
        $rank = 1;
        foreach ($scores as $p_id => $score) {
            $stmt = $this->db->prepare("
                INSERT INTO topsis_detail (run_id, permohonan_id, k1_kelengkapan, k2_rasio_fuzzy, k3_temuan, k4_urgensi, k5_usia_hari, skor, ranking)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $run_id,
                $p_id,
                $matrix[$p_id]['K1'],
                $matrix[$p_id]['K2'],
                $matrix[$p_id]['K3'],
                $matrix[$p_id]['K4'],
                $matrix[$p_id]['K5'],
                $score,
                $rank++
            ]);
        }

        return [
            'success' => true,
            'run_id' => $run_id,
            'processed' => count($scores),
            'scores' => $scores
        ];
    }

    private function getPermohonanData($permohonan_id) {
        $stmt = $this->db->prepare("
            SELECT
                p.id,
                p.izin_id,
                p.tanggal_unggah,
                mi.urgensi,
                v.kelengkapan_persen,
                v.rasio_fuzzy_match,
                v.temuan_count,
                v.usia_berkas_hari
            FROM permohonan p
            INNER JOIN master_izin mi ON mi.id = p.izin_id
            LEFT JOIN verifikasi v ON v.permohonan_id = p.id
            WHERE p.id = ?
        ");
        $stmt->execute([$permohonan_id]);
        $data = $stmt->fetch();

        if (!$data) return null;

        if (!$data['kelengkapan_persen']) {
            $processor = new DocumentProcessor($this->db);
            $metrics = $processor->calculateMetrics($permohonan_id);
            $data['kelengkapan_persen'] = $metrics['kelengkapan'];
            $data['rasio_fuzzy_match'] = $metrics['rasio_fuzzy'];
            $data['temuan_count'] = $metrics['temuan'];
            $data['usia_berkas_hari'] = $metrics['usia_hari'];
        }

        return [
            'K1' => (float)$data['kelengkapan_persen'],
            'K2' => (float)$data['rasio_fuzzy_match'],
            'K3' => (int)$data['temuan_count'],
            'K4' => (int)$data['urgensi'],
            'K5' => (int)$data['usia_berkas_hari']
        ];
    }

    private function normalize($matrix) {
        $normalized = [];
        $sumSquares = ['K1' => 0, 'K2' => 0, 'K3' => 0, 'K4' => 0, 'K5' => 0];

        foreach ($matrix as $p_id => $values) {
            foreach ($values as $k => $v) {
                $sumSquares[$k] += pow($v, 2);
            }
        }

        foreach ($matrix as $p_id => $values) {
            $normalized[$p_id] = [];
            foreach ($values as $k => $v) {
                $sqrt = sqrt($sumSquares[$k]);
                $normalized[$p_id][$k] = $sqrt > 0 ? $v / $sqrt : 0;
            }
        }

        return $normalized;
    }

    private function applyWeight($normalized, $bobot) {
        $weighted = [];

        foreach ($normalized as $p_id => $values) {
            $weighted[$p_id] = [];
            foreach ($values as $k => $v) {
                $weighted[$p_id][$k] = $v * $bobot[$k]['value'];
            }
        }

        return $weighted;
    }

    private function getIdealSolution($weighted, $bobot) {
        $ideal = ['positive' => [], 'negative' => []];

        foreach (['K1', 'K2', 'K3', 'K4', 'K5'] as $k) {
            $values = array_column($weighted, $k);

            if ($bobot[$k]['type'] == 'benefit') {
                $ideal['positive'][$k] = max($values);
                $ideal['negative'][$k] = min($values);
            } else {
                $ideal['positive'][$k] = min($values);
                $ideal['negative'][$k] = max($values);
            }
        }

        return $ideal;
    }

    private function calculateDistances($weighted, $ideal) {
        $distances = [];

        foreach ($weighted as $p_id => $values) {
            $d_positive = 0;
            $d_negative = 0;

            foreach ($values as $k => $v) {
                $d_positive += pow($v - $ideal['positive'][$k], 2);
                $d_negative += pow($v - $ideal['negative'][$k], 2);
            }

            $distances[$p_id] = [
                'positive' => sqrt($d_positive),
                'negative' => sqrt($d_negative)
            ];
        }

        return $distances;
    }

    private function calculateScores($distances) {
        $scores = [];

        foreach ($distances as $p_id => $d) {
            $total = $d['positive'] + $d['negative'];
            $scores[$p_id] = $total > 0 ? $d['negative'] / $total : 0;
        }

        return $scores;
    }

    public function getLastRun() {
        $stmt = $this->db->query("
            SELECT tr.*, COUNT(td.id) as jumlah_data
            FROM topsis_run tr
            LEFT JOIN topsis_detail td ON td.run_id = tr.id
            GROUP BY tr.id
            ORDER BY tr.waktu DESC
            LIMIT 1
        ");
        return $stmt->fetch();
    }

    public function getRunDetail($run_id) {
        $stmt = $this->db->prepare("
            SELECT
                td.*,
                p.pemohon_nama,
                mi.nama_izin,
                p.tanggal_unggah
            FROM topsis_detail td
            INNER JOIN permohonan p ON p.id = td.permohonan_id
            INNER JOIN master_izin mi ON mi.id = p.izin_id
            WHERE td.run_id = ?
            ORDER BY td.ranking ASC
        ");
        $stmt->execute([$run_id]);
        return $stmt->fetchAll();
    }
}
