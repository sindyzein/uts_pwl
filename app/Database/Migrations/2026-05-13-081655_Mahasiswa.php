<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Mahasiswa extends Migration
{
    public function up()
    {
        // Mendefinisikan kolom untuk tabel mahasiswa
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'prodi' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
        ]);

        // Menjadikan kolom 'id' sebagai Primary Key
        $this->forge->addKey('id', true);
        
        // Membuat tabel 'mahasiswa'
        $this->forge->createTable('mahasiswa');
    }

    public function down()
    {
        // Menghapus tabel jika kita melakukan rollback
        $this->forge->dropTable('mahasiswa');
    }
}