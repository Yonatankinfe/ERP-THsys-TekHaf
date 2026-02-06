<?php

return [
    'bankTitle'       => 'Banks',
    'bank'            => 'bank',
    'banks'           => 'Banks',
    'banksAccusative' => 'banks',
    'newBank'         => 'New bank',
    'new'             => 'New',
    'editBank'        => 'Edit bank',
    'editBanks'       => 'Edit bank',
    'newBanks'        => 'New bank',
    'saveBank'        => 'Save bank',
    'backToBanks'     => 'Back to Banks',
    
    // Basic fields
    'id'              => 'ID',
    'bankName'        => 'Bank name',
    'bankNameAccusative' => 'Bank name',
    'enterBankName'   => 'Enter bank name',
    'name'            => 'Name',
    'description'     => 'Description',
    'status'          => 'Status',
    'title'           => 'Title',
    
    // Status values
    'active'          => 'Active',
    'inactive'        => 'Inactive',
    'draft'           => 'Draft',
    'pending'         => 'Pending',
    'approved'        => 'Approved',
    'rejected'        => 'Rejected',
    'close'        => 'Close',
    
    // Actions
    'approve'         => 'Approve',
    'reject'          => 'Reject',
    'cancel'          => 'Cancel',
    'backToDraft'     => 'Back to draft',
    'requestApproval' => 'Request approval',
    'deleteSelected'  => 'Delete Selected',
    'actions'         => 'Actions',
    'view'            => 'View',
    'edit'            => 'Edit',
    'delete'          => 'Delete',
    'confirmDelete'   => 'Are you sure you want to delete this bank?',
    'noBanksFound'    => 'No banks found',
    
    // Approval workflow
    'approvalStatus'     => 'Approval status',
    'approvalDetails'    => 'Approval details',
    'approvalComments'   => 'Approval comment',
    'approvalCommentsAt' => 'Approval comment at',
    'approvedBy'         => 'Approved by',
    'approvedAt'         => 'Approved at',
    'rejectedBy'         => 'Rejected by',
    'rejectedAt'         => 'Rejected at',
    'rejectedReason'     => 'Rejected reason',
    'rejectedCommentsAt' => 'Rejected comment at',
    'rejectionDetails'   => 'Rejection details',
    'revertBy'           => 'Reverted by',
    'revertAt'           => 'Reverted at',
    'revertCommentsAt'   => 'Reverted comment at',
    'revertComments'     => 'Revert comment',
    'comment'            => 'Comment',
    
    // Timestamps and user info
    'createdAt'       => 'Created at',
    'updatedAt'       => 'Updated at',
    'createdBy'       => 'Created by',
    'updatedBy'       => 'Updated by',
    'actionBy'        => 'Action by',
    'actionAt'        => 'Action at',
    'updated'         => 'Updated',
    
    // Success messages
    'successfullConvertedToDraft' => 'Successfully converted to draft',
    'successfullRejected'         => 'Successfully rejected',
    'successfullApproved'         => 'Successfully approved',
    'bankCreated'                 => 'Bank created successfully',
    'bankUpdated'                 => 'Bank updated successfully',
    'bankDeleted'                 => 'Bank deleted successfully',
    
    // Error messages
    'bankWasDeleted'  => 'This bank was deleted',
    'restoreBank'     => 'Restore bank?',
    'bankNotFound'    => 'Bank not found',
    'accessDenied'    => 'Access denied',
    
    // General
    'about'           => 'About',
    'content'         => 'Content',
    'category'        => 'Category',
    'excerpt'         => 'Excerpt',
    'urlSlug'         => 'URL Slug',
    
    // Filter labels
    'headingCategory' => 'Category',
    'headingCreated'  => 'Created',
    'labelDay'        => 'day',
    'labelDays'       => 'days',
    'labelWeek'       => 'week',
    'labelWeeks'      => 'weeks',
    'labelMonth'      => 'month',
    'labelMonths'     => 'months',
    'labelYear'       => 'year',
    'labelAnyTime'    => 'at any time',
    'labelBanks'      => 'Banks',
    'labelBank'       => 'Bank',
    
    // Recycler
    'recycler'        => [
        'label'   => 'Banks',
        'columns' => [
            'id'         => 'ID',
            'bank_name'  => 'Bank Name',
            'status'     => 'Status',
            'deleted_at' => 'Deleted At',
        ],
    ],

    // Meta input groups
    'entry_status' => 'Entry Status',
    'author_info'  => 'Author Info',
    'author_name'  => 'Author name',
    'author_email' => 'Author email',
    'published'    => 'Published',
    'show_contacts' => 'Show contact block',
];
