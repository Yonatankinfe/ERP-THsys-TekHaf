<?php

namespace App\Modules\Documents\Models;

use CodeIgniter\Model;

class DocumentPinModel extends Model
{
    protected $table          = 'document_pins';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'user_id',
        'document_id',
        'created_at',
        'updated_at',
    ];

    /**
     * Find a single pin record for the given user and document.
     */
    public function findByUserAndDocument(int $userId, int $documentId): ?object
    {
        return $this->where('user_id', $userId)
                    ->where('document_id', $documentId)
                    ->first();
    }

    /**
     * Get pin counts (distinct users) for the given document IDs, sorted desc, limited.
     *
     * @param int[] $documentIds
     * @param int   $limit
     * @return object[]
     */
    public function getTopPinnedForDocuments(array $documentIds, int $limit = 10): array
    {
        if (empty($documentIds)) {
            return [];
        }

        return $this->select('document_id, COUNT(DISTINCT user_id) AS pin_count')
                    ->whereIn('document_id', $documentIds)
                    ->groupBy('document_id')
                    ->orderBy('pin_count', 'DESC')
                    ->findAll($limit);
    }
}
