<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DonacionesPago extends Migration
{
    public function up()
    {
        // DonacionModel usa timestamps (created_at y updated_at) y guarda el id del pago de Mercado Pago
        $this->forge->addColumn('Donaciones', [
            'payment_id' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'preference_id'],
            'updated_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'created_at'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('Donaciones', ['payment_id', 'updated_at']);
    }
}
