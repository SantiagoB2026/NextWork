<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PerfilDescripcion extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('descripcion', 'Usuario')) {
            $this->forge->addColumn('Usuario', [
                'descripcion' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('descripcion', 'Usuario')) {
            $this->forge->dropColumn('Usuario', 'descripcion');
        }
    }
}
