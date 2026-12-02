<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Denuncias extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_denuncia' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'id_proyecto' => ['type' => 'INT', 'unsigned' => true],
            'id_usuario'  => ['type' => 'INT', 'unsigned' => true],
            'motivo'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'descripcion' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id_denuncia', true);
        $this->forge->addUniqueKey(['id_proyecto', 'id_usuario'], 'uq_denuncia_proyecto_usuario');
        $this->forge->addKey('id_usuario');
        $this->forge->addForeignKey('id_proyecto', 'Proyectos', 'id_proyecto', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_usuario', 'Usuario', 'id_usuario', 'CASCADE', 'CASCADE');
        $this->forge->createTable('Denuncias');
    }

    public function down()
    {
        $this->forge->dropTable('Denuncias', true);
    }
}
