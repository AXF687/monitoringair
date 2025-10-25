<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TabelAir extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id' => [
            'type'           => 'INT',
            'constraint'     => 11,
            'unsigned'       => true,
            'auto_increment' => true,
        ],
        'ketinggian' => [
            'type'       => 'FLOAT',
        ],
        'persentase' => [
            'type'       => 'FLOAT',
        ],
        'status_relay' => [
            'type'       => 'TINYINT',
            'constraint' => 1,
            'default'    => 0, // Default mati
        ],
        'manual_control' => [
            'type'       => 'TINYINT',
            'constraint' => 1,
            'default'    => 0, 
            'null'       => false
        ],
        'created_at' => [
            'type'       => 'DATETIME',
            'null'       => true,
        ],
        'updated_at' => [
            'type'    => 'DATETIME',
            'null'    => true,
        ],

    ]);
    $this->forge->addKey('id', true);
    $this->forge->createTable('air');
}
public function down()
{
    $this->forge->dropTable('air');
}
}
