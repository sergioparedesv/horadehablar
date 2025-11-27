<?php

use yii\db\Migration;

/**
 * Class m251127_153028_seed_users
 */
class m251127_153028_seed_users extends Migration
{
    public function safeUp()
    {
        $security = new \yii\base\Security();

        $this->batchInsert('{{%user}}',
            ['nombre', 'email', 'telefono', 'password_hash', 'auth_key', 'rol', 'status', 'created_at', 'updated_at'],
            [
                [
                    'Admin Root',
                    'admin@demo.local',
                    '3000000001',
                    $security->generatePasswordHash('admin123'),
                    $security->generateRandomString(),
                    'admin',
                    10,
                    time(),
                    time(),
                ],
                [
                    'Gestor App',
                    'gestor@demo.local',
                    '3000000002',
                    $security->generatePasswordHash('gestor123'),
                    $security->generateRandomString(),
                    'gestor',
                    10,
                    time(),
                    time(),
                ],
                [
                    'Denunciante',
                    'user@demo.local',
                    '3000000003',
                    $security->generatePasswordHash('user123'),
                    $security->generateRandomString(),
                    'usuario',
                    10,
                    time(),
                    time(),
                ],
            ]
        );
    }

}
