<?php

use yii\db\Migration;

class m251127_003733_create_user_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'nombre' => $this->string()->notNull(),
            'email' => $this->string()->notNull()->unique(),
            'telefono' => $this->string(20)->null(),
            'password_hash' => $this->string()->notNull(),
            'auth_key' => $this->string(32)->notNull(),
            'rol' => $this->string(20)->notNull()->defaultValue('usuario'),
            'status' => $this->smallInteger()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
