<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/** ActiveRecord tiket yang mengikuti tabel tiket_customer_service. */
class TiketCs extends ActiveRecord
{
    public const STATUS_BARU = 'baru';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';

    public static function tableName(): string
    {
        return '{{%tiket_customer_service}}';
    }

    public function rules(): array
    {
        return [
            [['kode_tiket', 'nik', 'kategori'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['nik', 'ditangani_oleh'], 'integer'],
            [['kode_tiket'], 'string', 'max' => 32],
            [['kategori'], 'string', 'max' => 80],
            [['subjek'], 'string', 'max' => 180],
            [['subjek', 'kategori'], 'trim'],
            [['status'], 'default', 'value' => self::STATUS_BARU],
            [['status'], 'in', 'range' => [self::STATUS_BARU, self::STATUS_DIPROSES, self::STATUS_SELESAI]],
            [
                ['nik'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Pasien::class,
                'targetAttribute' => ['nik' => 'nik'],
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id_tiket' => 'ID Tiket',
            'kode_tiket' => 'Kode Tiket',
            'nik' => 'NIK Pasien',
            'kategori' => 'Kategori',
            'subjek' => 'Subjek',
            'status' => 'Status',
            'dibuat_pada' => 'Tanggal Masuk',
        ];
    }

    public static function statusList(): array
    {
        return [
            self::STATUS_BARU => 'Baru',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SELESAI => 'Selesai',
        ];
    }

    public function getPasien(): ActiveQuery
    {
        return $this->hasOne(Pasien::class, ['nik' => 'nik']);
    }

    public function getPesan(): ActiveQuery
    {
        return $this->hasMany(PesanCustomerService::class, ['id_tiket' => 'id_tiket'])
            ->orderBy(['dibuat_pada' => SORT_ASC]);
    }

    public function getBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_SELESAI => 'bg-success-subtle text-success border border-success-subtle',
            self::STATUS_DIPROSES => 'bg-info-subtle text-info border border-info-subtle',
            default => 'bg-primary-subtle text-primary border border-primary-subtle',
        };
    }
}