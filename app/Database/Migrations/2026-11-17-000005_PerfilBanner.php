<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PerfilBanner extends Migration
{
    public function up()
    {
        $columnas = [];

        // Por si tu base se creó antes de agregar foto_perfil a la migración de Usuario
        if (! $this->db->fieldExists('foto_perfil', 'Usuario')) {
            $columnas['foto_perfil'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true];
        }

        if (! $this->db->fieldExists('banner', 'Usuario')) {
            $columnas['banner'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true];
        }

        if (! empty($columnas)) {
            $this->forge->addColumn('Usuario', $columnas);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('banner', 'Usuario')) {
            $this->forge->dropColumn('Usuario', 'banner');
        }
    }
}
