<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusAndDocumentLinkToWorkExperienceAndEducation extends Migration
{
    public function up()
    {
        // work_experience_employees: add document_hash and status
        if ($this->db->tableExists('work_experience_employees')) {
            $fields = [];

            if (! $this->db->fieldExists('document_hash', 'work_experience_employees')) {
                $fields['document_hash'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'hash_id',
                ];
            }

            if (! $this->db->fieldExists('status', 'work_experience_employees')) {
                $fields['status'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                    'after'      => 'end_date',
                ];
            }

            if (! empty($fields)) {
                $this->forge->addColumn('work_experience_employees', $fields);
            }
        }

        // education_history_employees: add document_hash and status
        if ($this->db->tableExists('education_history_employees')) {
            $fields = [];

            if (! $this->db->fieldExists('document_hash', 'education_history_employees')) {
                $fields['document_hash'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'hash_id',
                ];
            }

            if (! $this->db->fieldExists('status', 'education_history_employees')) {
                $fields['status'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                    'after'      => 'cgpa',
                ];
            }

            if (! empty($fields)) {
                $this->forge->addColumn('education_history_employees', $fields);
            }
        }
    }

    public function down()
    {
        // Drop fields if they exist (safe rollback)
        if ($this->db->tableExists('work_experience_employees')) {
            if ($this->db->fieldExists('document_hash', 'work_experience_employees')) {
                $this->forge->dropColumn('work_experience_employees', 'document_hash');
            }
            if ($this->db->fieldExists('status', 'work_experience_employees')) {
                $this->forge->dropColumn('work_experience_employees', 'status');
            }
        }

        if ($this->db->tableExists('education_history_employees')) {
            if ($this->db->fieldExists('document_hash', 'education_history_employees')) {
                $this->forge->dropColumn('education_history_employees', 'document_hash');
            }
            if ($this->db->fieldExists('status', 'education_history_employees')) {
                $this->forge->dropColumn('education_history_employees', 'status');
            }
        }
    }
}
