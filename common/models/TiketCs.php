<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveRecord;

/**
 * This is the model class for table "tiket_cs".
 *
 * @property int $id
 * @property string $nama
 * @property string $email
 * @property string $no_hp
 * @property string $kategori
 * @property string $pesan
 * @property string $status
 * @property string $balasan
 * @property string $created_at
 */
class TiketCs extends ActiveRecord
{
    public const STATUS_BARU = 'Baru';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_SELESAI = 'Selesai';

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%tiket_cs}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['nama', 'email', 'kategori', 'pesan'], 'required'],
            [['pesan', 'balasan'], 'string'],
            [['nama', 'email'], 'string', 'max' => 120],
            [['no_hp'], 'string', 'max' => 32],
            [['kategori'], 'string', 'max' => 80],
            [['email'], 'email'],
            [['status'], 'default', 'value' => self::STATUS_BARU],
            [['status'], 'in', 'range' => [self::STATUS_BARU, self::STATUS_DIPROSES, self::STATUS_SELESAI]],
            [['balasan'], 'default', 'value' => ''],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID Tiket',
            'nama' => 'Nama Pengirim',
            'email' => 'Email',
            'no_hp' => 'No. HP / WhatsApp',
            'kategori' => 'Kategori Bantuan',
            'pesan' => 'Pesan / Pertanyaan',
            'status' => 'Status',
            'balasan' => 'Balasan Admin Klinik',
            'created_at' => 'Tanggal Masuk',
        ];
    }

    /**
     * Daftar opsi status tiket CS.
     *
     * @return array<string, string>
     */
    public static function statusList(): array
    {
        return [
            self::STATUS_BARU => 'Baru',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SELESAI => 'Selesai',
        ];
    }

    /**
     * Kelas badge Bootstrap sesuai status tiket.
     */
    public function getBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_SELESAI => 'bg-success-subtle text-success border border-success-subtle',
            self::STATUS_DIPROSES => 'bg-info-subtle text-info border border-info-subtle',
            default => 'bg-primary-subtle text-primary border border-primary-subtle',
        };
    }
}
