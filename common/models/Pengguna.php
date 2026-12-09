<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\base\NotSupportedException;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "pengguna".
 *
 * @property int $id
 * @property string $nama
 * @property string $email
 * @property string $no_hp
 * @property string $password_hash
 * @property string $peran
 * @property string $auth_key
 * @property string $created_at
 *
 * @property Dokter|null $dokter
 */
class Pengguna extends ActiveRecord implements IdentityInterface
{
    public const ROLE_PASIEN = 'pasien';
    public const ROLE_DOKTER = 'dokter';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PETUGAS = 'petugas';
    public const ROLE_DEVELOPER = 'developer';

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return '{{%pengguna}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['nama', 'email', 'password_hash', 'peran'], 'required'],
            [['nama', 'email'], 'string', 'max' => 120],
            [['no_hp'], 'string', 'max' => 32],
            [['email'], 'email'],
            [['email'], 'unique', 'message' => 'Email sudah terdaftar. Silakan masuk menggunakan akun Anda.'],
            [['peran'], 'in', 'range' => [
                self::ROLE_PASIEN,
                self::ROLE_DOKTER,
                self::ROLE_ADMIN,
                self::ROLE_PETUGAS,
                self::ROLE_DEVELOPER,
            ]],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'nama' => 'Nama Lengkap',
            'email' => 'Email',
            'no_hp' => 'No. HP',
            'peran' => 'Peran',
            'created_at' => 'Dibuat Pada',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentity($id): ?Pengguna
    {
        return static::findOne(['id' => $id]);
    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null): never
    {
        throw new NotSupportedException('"findIdentityByAccessToken" tidak didukung.');
    }

    /**
     * Mencari pengguna berdasarkan alamat email (opsional filter peran).
     */
    public static function findByEmail(string $email, ?string $role = null): ?Pengguna
    {
        $condition = ['email' => strtolower(trim($email))];
        if ($role !== null) {
            $condition['peran'] = $role;
        }
        return static::findOne($condition);
    }

    /**
     * {@inheritdoc}
     */
    public function getId(): int
    {
        return (int) $this->getPrimaryKey();
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey(): string
    {
        return (string) $this->auth_key;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey): bool
    {
        return $this->getAuthKey() === $authKey;
    }

    /**
     * Memvalidasi kata sandi terhadap hash tersimpan.
     */
    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    /**
     * Mengatur hash kata sandi baru.
     */
    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /**
     * Menghasilkan auth key acak untuk rememberMe.
     */
    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    /**
     * Gets query for [[Dokter]].
     */
    public function getDokter(): ActiveQuery
    {
        return $this->hasOne(Dokter::class, ['pengguna_id' => 'id']);
    }
}
