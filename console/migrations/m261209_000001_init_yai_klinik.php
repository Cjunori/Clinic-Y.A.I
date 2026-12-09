<?php

declare(strict_types=1);

use yii\db\Migration;

/**
 * Inisialisasi skema basis data dan data awal Y.A.I KLINIK.
 */
class m261209_000001_init_yai_klinik extends Migration
{
    public function safeUp()
    {
        $isSqlite = $this->db->driverName === 'sqlite';
        $tableOptions = $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB'
            : null;

        $this->createTable('{{%pengguna}}', [
            'id' => $this->primaryKey(),
            'nama' => $this->string(120)->notNull(),
            'email' => $this->string(120)->notNull()->unique(),
            'no_hp' => $this->string(32)->notNull()->defaultValue(''),
            'password_hash' => $this->string(255)->notNull(),
            'peran' => $this->string(20)->notNull()->defaultValue('pasien'),
            'auth_key' => $this->string(32)->notNull()->defaultValue(''),
            'created_at' => $this->dateTime()->notNull(),
        ], $tableOptions);

        $dokterCols = [
            'id' => $this->primaryKey(),
            'pengguna_id' => $this->integer()->notNull()->unique(),
            'spesialisasi' => $this->string(120)->notNull(),
            'poli' => $this->string(120)->notNull(),
            'layanan_utama' => $this->string(80)->notNull(),
            'no_str' => $this->string(64)->notNull(),
            'pengalaman_tahun' => $this->integer()->notNull()->defaultValue(5),
            'bio' => $this->text()->notNull(),
        ];
        if ($isSqlite) {
            $dokterCols[] = 'FOREIGN KEY ([[pengguna_id]]) REFERENCES {{%pengguna}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
        }
        $this->createTable('{{%dokter}}', $dokterCols, $tableOptions);
        if (!$isSqlite) {
            $this->addForeignKey(
                'fk_dokter_pengguna',
                '{{%dokter}}',
                'pengguna_id',
                '{{%pengguna}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
        }

        $jadwalCols = [
            'id' => $this->primaryKey(),
            'dokter_id' => $this->integer()->notNull(),
            'hari' => $this->integer()->notNull(),
            'jam_slot' => $this->string(32)->notNull(),
            'kuota' => $this->integer()->notNull()->defaultValue(5),
            'aktif' => $this->smallInteger()->notNull()->defaultValue(1),
        ];
        if ($isSqlite) {
            $jadwalCols[] = 'FOREIGN KEY ([[dokter_id]]) REFERENCES {{%dokter}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
        }
        $this->createTable('{{%jadwal_dokter}}', $jadwalCols, $tableOptions);
        if (!$isSqlite) {
            $this->addForeignKey(
                'fk_jadwal_dokter_dokter',
                '{{%jadwal_dokter}}',
                'dokter_id',
                '{{%dokter}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
        }

        $reservasiCols = [
            'id' => $this->primaryKey(),
            'kode_booking' => $this->string(32)->notNull()->unique(),
            'pasien_id' => $this->integer()->notNull(),
            'dokter_id' => $this->integer()->notNull(),
            'jadwal_id' => $this->integer()->notNull(),
            'layanan' => $this->string(80)->notNull(),
            'tanggal' => $this->date()->notNull(),
            'jam_slot' => $this->string(32)->notNull(),
            'keluhan' => $this->text()->notNull(),
            'status' => $this->string(24)->notNull()->defaultValue('Terjadwal'),
            'sumber' => $this->string(24)->notNull()->defaultValue('Online'),
            'created_at' => $this->dateTime()->notNull(),
        ];
        if ($isSqlite) {
            $reservasiCols[] = 'FOREIGN KEY ([[pasien_id]]) REFERENCES {{%pengguna}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
            $reservasiCols[] = 'FOREIGN KEY ([[dokter_id]]) REFERENCES {{%dokter}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
            $reservasiCols[] = 'FOREIGN KEY ([[jadwal_id]]) REFERENCES {{%jadwal_dokter}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
        }
        $this->createTable('{{%reservasi}}', $reservasiCols, $tableOptions);
        if (!$isSqlite) {
            $this->addForeignKey(
                'fk_reservasi_pasien',
                '{{%reservasi}}',
                'pasien_id',
                '{{%pengguna}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
            $this->addForeignKey(
                'fk_reservasi_dokter',
                '{{%reservasi}}',
                'dokter_id',
                '{{%dokter}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
            $this->addForeignKey(
                'fk_reservasi_jadwal',
                '{{%reservasi}}',
                'jadwal_id',
                '{{%jadwal_dokter}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
        }

        $antreanCols = [
            'id' => $this->primaryKey(),
            'reservasi_id' => $this->integer()->notNull()->unique(),
            'nomor_antrean' => $this->string(16)->notNull(),
            'urutan' => $this->integer()->notNull(),
            'tanggal' => $this->date()->notNull(),
            'status' => $this->string(24)->notNull()->defaultValue('Terjadwal'),
            'waktu_checkin' => $this->dateTime()->null(),
            'updated_at' => $this->dateTime()->notNull(),
        ];
        if ($isSqlite) {
            $antreanCols[] = 'FOREIGN KEY ([[reservasi_id]]) REFERENCES {{%reservasi}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
        }
        $this->createTable('{{%antrean}}', $antreanCols, $tableOptions);
        if (!$isSqlite) {
            $this->addForeignKey(
                'fk_antrean_reservasi',
                '{{%antrean}}',
                'reservasi_id',
                '{{%reservasi}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
        }

        $pemeriksaanCols = [
            'id' => $this->primaryKey(),
            'reservasi_id' => $this->integer()->notNull()->unique(),
            'dokter_id' => $this->integer()->notNull(),
            'pasien_id' => $this->integer()->notNull(),
            'tekanan_darah' => $this->string(32)->notNull()->defaultValue('120/80 mmHg'),
            'suhu_tubuh' => $this->string(32)->notNull()->defaultValue('36.6 C'),
            'diagnosa' => $this->text()->notNull(),
            'tindakan' => $this->text()->notNull(),
            'resep' => $this->text()->notNull(),
            'catatan' => $this->text()->notNull(),
            'tanggal_periksa' => $this->dateTime()->notNull(),
        ];
        if ($isSqlite) {
            $pemeriksaanCols[] = 'FOREIGN KEY ([[reservasi_id]]) REFERENCES {{%reservasi}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
            $pemeriksaanCols[] = 'FOREIGN KEY ([[dokter_id]]) REFERENCES {{%dokter}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
            $pemeriksaanCols[] = 'FOREIGN KEY ([[pasien_id]]) REFERENCES {{%pengguna}} ([[id]]) ON DELETE CASCADE ON UPDATE CASCADE';
        }
        $this->createTable('{{%pemeriksaan}}', $pemeriksaanCols, $tableOptions);
        if (!$isSqlite) {
            $this->addForeignKey(
                'fk_pemeriksaan_reservasi',
                '{{%pemeriksaan}}',
                'reservasi_id',
                '{{%reservasi}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
            $this->addForeignKey(
                'fk_pemeriksaan_dokter',
                '{{%pemeriksaan}}',
                'dokter_id',
                '{{%dokter}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
            $this->addForeignKey(
                'fk_pemeriksaan_pasien',
                '{{%pemeriksaan}}',
                'pasien_id',
                '{{%pengguna}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
        }

        $this->createTable('{{%tiket_cs}}', [
            'id' => $this->primaryKey(),
            'nama' => $this->string(120)->notNull(),
            'email' => $this->string(120)->notNull(),
            'no_hp' => $this->string(32)->notNull()->defaultValue(''),
            'kategori' => $this->string(80)->notNull(),
            'pesan' => $this->text()->notNull(),
            'status' => $this->string(24)->notNull()->defaultValue('Baru'),
            'balasan' => $this->text()->notNull(),
            'created_at' => $this->dateTime()->notNull(),
        ], $tableOptions);

        $this->seedData();
    }

    public function safeDown()
    {
        $this->dropTable('{{%tiket_cs}}');
        $this->dropTable('{{%pemeriksaan}}');
        $this->dropTable('{{%antrean}}');
        $this->dropTable('{{%reservasi}}');
        $this->dropTable('{{%jadwal_dokter}}');
        $this->dropTable('{{%dokter}}');
        $this->dropTable('{{%pengguna}}');
    }

    private function seedData(): void
    {
        $now = date('Y-m-d H:i:s');
        $security = Yii::$app->security;

        $users = [
            [1, 'Siti Rahmawati', 'pasien@yaiklinik.id', '0812-8890-1122', $security->generatePasswordHash('pasien123'), 'pasien', $security->generateRandomString(), $now],
            [2, 'Budi Santoso', 'budi.santoso@yaiklinik.id', '0813-4421-9087', $security->generatePasswordHash('pasien123'), 'pasien', $security->generateRandomString(), $now],
            [3, 'dr. Nadia Kusuma, Sp.PD', 'dr.nadia@yaiklinik.id', '0811-2200-3344', $security->generatePasswordHash('dokter123'), 'dokter', $security->generateRandomString(), $now],
            [4, 'dr. Hendra Wijaya', 'dr.hendra@yaiklinik.id', '0811-2200-5566', $security->generatePasswordHash('dokter123'), 'dokter', $security->generateRandomString(), $now],
            [5, 'drg. Clara Hartono', 'drg.clara@yaiklinik.id', '0811-2200-7788', $security->generatePasswordHash('dokter123'), 'dokter', $security->generateRandomString(), $now],
            [6, 'dr. Rizky Pratama, Sp.A', 'dr.rizky@yaiklinik.id', '0811-2200-9900', $security->generatePasswordHash('dokter123'), 'dokter', $security->generateRandomString(), $now],
            [7, 'Casandra Jane', 'admin@yaiklinik.id', '0812-1000-2000', $security->generatePasswordHash('admin123'), 'admin', $security->generateRandomString(), $now],
            [8, 'Raden Fata', 'petugas@yaiklinik.id', '0812-3000-4000', $security->generatePasswordHash('petugas123'), 'petugas', $security->generateRandomString(), $now],
            [9, 'Tim Developer Y.A.I', 'dev@yaiklinik.id', '0812-9000-8000', $security->generatePasswordHash('dev123'), 'developer', $security->generateRandomString(), $now],
        ];

        $this->batchInsert('{{%pengguna}}', ['id', 'nama', 'email', 'no_hp', 'password_hash', 'peran', 'auth_key', 'created_at'], $users);

        $dokters = [
            [1, 3, 'Spesialis Penyakit Dalam', 'Poli Penyakit Dalam & MCU', 'Medical Check-Up', 'STR-3121100422091821', 11, 'Berpengalaman dalam evaluasi kesehatan menyeluruh (Medical Check-Up), pencegahan penyakit metabolik, dan konsultasi penyakit dalam.'],
            [2, 4, 'Dokter Umum & Vaksinasi', 'Poli Umum & Vaksinasi', 'Vaksinasi', 'STR-3111100319084512', 8, 'Menangani konsultasi medis umum, skrining pra-vaksinasi dewasa, vaksin influenza, HPV, serta sertifikat kesehatan perjalanan.'],
            [3, 5, 'Dokter Gigi Umum', 'Poli Gigi', 'Konsultasi Dokter', 'STR-3221100218073310', 7, 'Fokus pada perawatan gigi preventif, pembersihan karang gigi (scaling), penambalan estetis, dan konsultasi kesehatan mulut.'],
            [4, 6, 'Spesialis Anak', 'Poli Anak & Imunisasi', 'Vaksinasi', 'STR-3121100421065521', 10, 'Melayani imunisasi dasar & lanjutan anak, pemantauan tumbuh kembang, serta konsultasi kesehatan balita dan remaja.'],
        ];

        $this->batchInsert('{{%dokter}}', ['id', 'pengguna_id', 'spesialisasi', 'poli', 'layanan_utama', 'no_str', 'pengalaman_tahun', 'bio'], $dokters);

        $slotsByDokter = [
            1 => [
                ['08:00 - 09:00', 4],
                ['09:00 - 10:00', 4],
                ['10:30 - 11:30', 1],
                ['13:00 - 14:00', 5],
            ],
            2 => [
                ['08:00 - 09:00', 5],
                ['10:00 - 11:00', 5],
                ['14:00 - 15:00', 4],
                ['16:00 - 17:00', 4],
            ],
            3 => [
                ['09:00 - 10:00', 3],
                ['11:00 - 12:00', 3],
                ['15:00 - 16:00', 3],
            ],
            4 => [
                ['08:30 - 09:30', 4],
                ['10:30 - 11:30', 4],
                ['13:30 - 14:30', 4],
            ],
        ];

        $jadwalRows = [];
        $tracked = [];
        $jid = 1;
        for ($hari = 0; $hari <= 6; $hari++) {
            foreach ($slotsByDokter as $dokterId => $slots) {
                foreach ($slots as $slot) {
                    $jadwalRows[] = [$jid, $dokterId, $hari, $slot[0], $slot[1], 1];
                    $tracked["{$dokterId}_{$hari}_{$slot[0]}"] = $jid;
                    $jid++;
                }
            }
        }
        $this->batchInsert('{{%jadwal_dokter}}', ['id', 'dokter_id', 'hari', 'jam_slot', 'kuota', 'aktif'], $jadwalRows);

        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $threeDaysAgo = date('Y-m-d', strtotime('-3 days'));

        $todayDay = (int) date('w');
        $tomorrowDay = (int) date('w', strtotime('+1 day'));
        $pastDay = (int) date('w', strtotime('-3 days'));

        $reservasis = [
            [1, 'YAI-2026-001', 1, 1, $tracked["1_{$todayDay}_08:00 - 09:00"], 'Medical Check-Up', $today, '08:00 - 09:00', 'Paket Medical Check-Up Lengkap tahunan dan cek kolesterol', 'Menunggu', 'Online', $now],
            [2, 'YAI-2026-002', 2, 1, $tracked["1_{$todayDay}_10:30 - 11:30"], 'Medical Check-Up', $today, '10:30 - 11:30', 'Konsultasi hasil lab gula darah puasa', 'Terjadwal', 'Online', $now],
            [3, 'YAI-2026-003', 2, 2, $tracked["2_{$todayDay}_10:00 - 11:00"], 'Vaksinasi', $today, '10:00 - 11:00', 'Vaksin Influenza tahunan dewasa', 'Diperiksa', 'Online', $now],
            [4, 'YAI-2026-004', 1, 2, $tracked["2_{$tomorrowDay}_08:00 - 09:00"], 'Vaksinasi', $tomorrow, '08:00 - 09:00', 'Vaksinasi Influenza & konsultasi sertifikat kesehatan', 'Terjadwal', 'Online', $now],
            [5, 'YAI-2026-000', 1, 2, $tracked["2_{$pastDay}_14:00 - 15:00"], 'Konsultasi Dokter', $threeDaysAgo, '14:00 - 15:00', 'Demam ringan dan sakit tenggorokan sejak 2 hari', 'Selesai', 'Online', $now],
        ];
        $this->batchInsert('{{%reservasi}}', ['id', 'kode_booking', 'pasien_id', 'dokter_id', 'jadwal_id', 'layanan', 'tanggal', 'jam_slot', 'keluhan', 'status', 'sumber', 'created_at'], $reservasis);

        $antreans = [
            [1, 1, 'A-001', 1, $today, 'Menunggu', "{$today} 07:50:00", $now],
            [2, 2, 'A-002', 2, $today, 'Terjadwal', null, $now],
            [3, 3, 'B-001', 1, $today, 'Diperiksa', "{$today} 09:48:00", $now],
            [4, 4, 'B-001', 1, $tomorrow, 'Terjadwal', null, $now],
            [5, 5, 'B-003', 3, $threeDaysAgo, 'Selesai', "{$threeDaysAgo} 13:52:00", $now],
        ];
        $this->batchInsert('{{%antrean}}', ['id', 'reservasi_id', 'nomor_antrean', 'urutan', 'tanggal', 'status', 'waktu_checkin', 'updated_at'], $antreans);

        $this->insert('{{%pemeriksaan}}', [
            'id' => 1,
            'reservasi_id' => 5,
            'dokter_id' => 2,
            'pasien_id' => 1,
            'tekanan_darah' => '118/76 mmHg',
            'suhu_tubuh' => '37.2 C',
            'diagnosa' => 'Faringitis akut ringan (ISPA non-komplikasi)',
            'tindakan' => 'Pemeriksaan fisik THT, edukasi hidrasi & istirahat cukup',
            'resep' => 'Paracetamol 500mg (3x1 bila demam), Vitamin C 500mg (1x1)',
            'catatan' => 'Kontrol kembali jika keluhan tidak membaik dalam 3 hari.',
            'tanggal_periksa' => "{$threeDaysAgo} 14:25:00",
        ]);

        $this->batchInsert('{{%tiket_cs}}', ['id', 'nama', 'email', 'no_hp', 'kategori', 'pesan', 'status', 'balasan', 'created_at'], [
            [
                1,
                'Andini Putri',
                'andini.putri@mail.id',
                '0815-7721-3341',
                'Medical Check-Up',
                'Apakah paket Medical Check-Up Lengkap memerlukan puasa 10 jam sebelumnya?',
                'Selesai',
                'Benar Ibu Andini, untuk paket MCU Lengkap mohon berpuasa 8–10 jam sebelum pengambilan darah (boleh minum air putih).',
                $now,
            ],
            [
                2,
                'Raka Mahendra',
                'raka.m@mail.id',
                '0812-6655-4412',
                'Vaksinasi',
                'Apakah stok vaksin HPV Gardasil 9 tersedia minggu ini?',
                'Baru',
                '',
                $now,
            ],
        ]);
    }
}
