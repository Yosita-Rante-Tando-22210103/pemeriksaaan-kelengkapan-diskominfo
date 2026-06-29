<?php

class DocumentProcessor {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function processPermohonan($permohonan_id) {
        $stmt = $this->db->prepare("SELECT izin_id FROM permohonan WHERE id = ?");
        $stmt->execute([$permohonan_id]);
        $permohonan = $stmt->fetch();

        if (!$permohonan) return false;

        $stmt = $this->db->prepare("SELECT * FROM permohonan_file WHERE permohonan_id = ?");
        $stmt->execute([$permohonan_id]);
        $files = $stmt->fetchAll();

        $stmt = $this->db->prepare("SELECT * FROM master_persyaratan WHERE izin_id = ?");
        $stmt->execute([$permohonan['izin_id']]);
        $persyaratan = $stmt->fetchAll();

        $stmt = $this->db->prepare("
            SELECT * FROM kamus_sinonim_persyaratan
            WHERE izin_id = ? OR izin_id IS NULL
        ");
        $stmt->execute([$permohonan['izin_id']]);
        $sinonim = $stmt->fetchAll();

        $sinonim_map = [];
        foreach ($sinonim as $s) {
            $variasi = explode(',', $s['variasi']);
            $sinonim_map[$s['keyword_resmi']] = [
                'variasi' => $variasi,
                'threshold' => $s['threshold']
            ];
        }

        foreach ($files as $file) {
            $this->processFile($file, $persyaratan, $sinonim_map);
        }

        return true;
    }

    private function processFile($file, $persyaratan, $sinonim_map) {
        $filename = $file['nama_file_asli'];
        $bestMatch = null;
        $bestSimilarity = 0;
        $threshold = 70;

        foreach ($persyaratan as $req) {
            $keywords = [$req['nama_persyaratan']];

            foreach ($sinonim_map as $resmi => $data) {
                if (stripos($req['nama_persyaratan'], $resmi) !== false) {
                    $keywords = array_merge($keywords, $data['variasi']);
                    $threshold = $data['threshold'];
                    break;
                }
            }

            $fuzzyResult = fuzzyMatch($filename, $keywords, $threshold);

            if ($fuzzyResult && $fuzzyResult['similarity'] > $bestSimilarity) {
                $bestMatch = $req;
                $bestSimilarity = $fuzzyResult['similarity'];
            }
        }

        if ($bestMatch && $bestSimilarity >= $threshold) {
            $stmt = $this->db->prepare("
                UPDATE permohonan_file
                SET persyaratan_id = ?, mapped_to = ?, similarity = ?,
                    hasil_verifikasi = 'pass', alasan_verifikasi = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $bestMatch['id'],
                $bestMatch['id'],
                $bestSimilarity,
                'Dicocokkan dengan fuzzy matching (similarity: ' . $bestSimilarity . '%)',
                $file['id']
            ]);
        } else {
            $stmt = $this->db->prepare("
                UPDATE permohonan_file
                SET hasil_verifikasi = 'fail', alasan_verifikasi = ?
                WHERE id = ?
            ");
            $stmt->execute([
                'Tidak dapat dicocokkan dengan persyaratan manapun',
                $file['id']
            ]);
        }
    }

    public function calculateMetrics($permohonan_id) {
        $kelengkapan = calculateKelengkapan($permohonan_id);
        $rasio_fuzzy = calculateRasioFuzzyMatch($permohonan_id);
        $temuan = calculateTemuanCount($permohonan_id);

        $stmt = $this->db->prepare("SELECT tanggal_unggah FROM permohonan WHERE id = ?");
        $stmt->execute([$permohonan_id]);
        $permohonan = $stmt->fetch();
        $usia_hari = calculateUsiaBerkas($permohonan['tanggal_unggah']);

        $stmt = $this->db->prepare("
            INSERT INTO verifikasi (permohonan_id, kelengkapan_persen, rasio_fuzzy_match, temuan_count, usia_berkas_hari)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                kelengkapan_persen = VALUES(kelengkapan_persen),
                rasio_fuzzy_match = VALUES(rasio_fuzzy_match),
                temuan_count = VALUES(temuan_count),
                usia_berkas_hari = VALUES(usia_berkas_hari)
        ");
        $stmt->execute([
            $permohonan_id,
            $kelengkapan,
            $rasio_fuzzy,
            $temuan,
            $usia_hari
        ]);

        return [
            'kelengkapan' => $kelengkapan,
            'rasio_fuzzy' => $rasio_fuzzy,
            'temuan' => $temuan,
            'usia_hari' => $usia_hari
        ];
    }
}
