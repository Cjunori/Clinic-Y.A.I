<?php

declare(strict_types=1);

namespace common\models;

use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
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

            [['nik'], 'integer', 'min' => 1, 'max' => 2147483647, 'message' => 'NIK harus berupa angka antara 1 sampai 2147483647.'],
            [['nik'], 'unique', 'message' => 'NIK sudah terdaftar pada akun pasien lain.'],
            [['no_telp'], 'integer', 'min' => 0, 'max' => 2147483647],
            [['id_user'], 'integer'],
            [['alamat'], 'string', 'max' => 32],
            [['alamat'], 'trim'],
            [['tgl_lahir'], 'date', 'format' => 'php:Y-m-d'],
            [['alamat', 'tgl_lahir', 'no_telp'], 'default', 'value' => null],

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

    public function attributeLabels(): array
    {
        return [
            'nik' => 'NIK / ID Pasien',
            'alamat' => 'Alamat Singkat',
            'tgl_lahir' => 'Tanggal Lahir',
            'no_telp' => 'Nomor Telepon',
            'id_user' => 'Akun Pengguna',
        ];
    }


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
