<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * ActiveRecord untuk tabel `pasien` pada database `yai_klinik`.
 *
 * @property int $nik
 * @property string|null $alamat
 * @property string|null $tgl_lahir
 * @property int|null $no_telp
 * @property int|null $id_user
 *
 * @property User|null $user
 * @property Reservasi[] $reservasis
 * @property TiketCs[] $tiketCs
 */
class Pasien extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%pasien}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['nik'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['nik', 'no_telp', 'id_user'], 'integer'],
            [['nik'], 'integer', 'min' => 1, 'max' => 2147483647],
            [['no_telp'], 'integer', 'min' => 1, 'max' => 2147483647],
            [['nik'], 'unique', 'message' => 'NIK sudah terdaftar.'],
            [['alamat'], 'string', 'max' => 32],
            [['tgl_lahir'], 'date', 'format' => 'php:Y-m-d'],
            [['alamat', 'tgl_lahir', 'no_telp', 'id_user'], 'default', 'value' => null],
            [
                ['id_user'],
                'exist',
                'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => ['id_user' => 'id'],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'nik' => 'NIK',
            'alamat' => 'Alamat',
            'tgl_lahir' => 'Tanggal Lahir',
            'no_telp' => 'No. Telepon',
            'id_user' => 'Akun User',
        ];
    }

    /**
     * Relasi ke akun user pasien.
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'id_user']);
    }

    /**
     * Relasi ke daftar reservasi pasien.
     */
    public function getReservasis(): ActiveQuery
    {
        return $this->hasMany(Reservasi::class, ['nik' => 'nik']);
    }

    /**
     * Relasi ke tiket Customer Service pasien.
     */
    public function getTiketCs(): ActiveQuery
    {
        return $this->hasMany(TiketCs::class, ['nik' => 'nik']);
    }

    /**
     * Nama tampilan pasien dari tabel user atau fallback NIK.
     */
    public function getNamaLengkap(): string
    {
        return $this->user->username ?? ('Pasien #' . $this->nik);
    }
}
