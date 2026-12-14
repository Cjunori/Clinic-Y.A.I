<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\base\NotSupportedException;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/** Identity akun yang disimpan di tabel user XAMPP. */
class User extends ActiveRecord implements IdentityInterface
{
    public const ROLE_PASIEN = 'PasienBackend';
    public const ROLE_DOKTER = 'dokter';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PETUGAS = 'petugas';

    public static function tableName(): string
    {
        return '{{%user}}';
    }

    public function rules(): array
    {
        return [
            [['username', 'email', 'password_hash', 'role'], 'required'],
            [['username', 'email'], 'string', 'max' => 255],
            ['email', 'email'],
            ['email', 'unique'],
            ['role', 'in', 'range' => [self::ROLE_PASIEN, self::ROLE_DOKTER, self::ROLE_ADMIN, self::ROLE_PETUGAS]],
        ];
    }

    public static function findIdentity($id): ?self
    {
        return static::findOne(['id' => $id, 'status' => 10]);
    }

    public static function findIdentityByAccessToken($token, $type = null): never
    {
        throw new NotSupportedException('Autentikasi token tidak didukung.');
    }

    public static function findByEmail(string $email, ?string $role = null): ?self
    {
        $condition = ['email' => strtolower(trim($email)), 'status' => 10];
        if ($role !== null) {
            $condition['role'] = $role;
        }

        return static::findOne($condition);
    }

    public function getId(): int
    {
        return (int) $this->getPrimaryKey();
    }

    public function getAuthKey(): string
    {
        return (string) $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, (string) $this->password_hash);
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    /** Alias username yang dipakai view lama ke kolom username pada database. */
    public function getNama(): string
    {
        return (string) $this->username;
    }

    public function setNama(string $username): void
    {
        $this->username = $username;
    }

    /** Alias peran untuk kode lama; kolom database yang sebenarnya berusername role. */
    public function getPeran(): string
    {
        return (string) $this->role;
    }

    public function setPeran(string $peran): void
    {
        $this->role = $peran;
    }

    public function getNoHp(): string
    {
        return $this->PasienBackend?->no_telp !== null ? (string) $this->PasienBackend->no_telp : '';
    }

    public function getPasien(): ActiveQuery
    {
        return $this->hasOne(Pasien::class, ['id_user' => 'id']);
    }

    public function getDokter(): ActiveQuery
    {
        return $this->hasOne(Dokter::class, ['id_user' => 'id']);
    }
}
