<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class PurchaseRequisitionVisibility extends BaseConfig
{
    /**
     * Maps a "view scope" permission to the approval_status values it
     * grants visibility into, regardless of who requested/created the PR.
     *
     * To give a new group workflow-stage visibility:
     *   1. Add a permission here (and in Config/Permissions.php).
     *   2. Assign it to the group in Bonfire's admin UI.
     * No controller or model changes required.
     *
     * A user can hold more than one scope — their visible statuses are
     * the union of every scope they're granted.
     */
    public array $statusScopes = [
        'purchaserequisitions.view_stage_gm' => [
            'pending_gm',
            'approved',
            'converted_to_po',
        ],
        'purchaserequisitions.view_stage_procurement' => [
            'draft',
            'pending',
            'pending_procurement',
            'pending_gm',
            'approved',
            'converted_to_po',
        ],
    ];
}