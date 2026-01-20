<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStudentProfilesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'student_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false,
                'unique' => true,
            ],
            'about' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'education_institution' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'education_degree' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'education_field' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'education_start_year' => [
                'type' => 'INT',
                'constraint' => 4,
                'null' => true,
            ],
            'education_end_year' => [
                'type' => 'INT',
                'constraint' => 4,
                'null' => true,
            ],
            'experience_position' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'experience_company' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'experience_description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'experience_start_year' => [
                'type' => 'INT',
                'constraint' => 4,
                'null' => true,
            ],
            'experience_end_year' => [
                'type' => 'INT',
                'constraint' => 4,
                'null' => true,
            ],
            'skills' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'address' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true,
            ],
            'profile_picture' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('student_id');
        $this->forge->addForeignKey('student_id', 'students', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('student_profiles');
    }

    public function down()
    {
        $this->forge->dropTable('student_profiles');
    }
}
