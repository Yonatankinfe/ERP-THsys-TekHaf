<?php

return [
    'title'           => 'Loans',
    'loan'            => 'loan',
    'loans'           => 'Loans',
    'loansAccusative' => 'loans',
    'newLoan'         => 'New loan',
    'new'             => 'New',
    'editLoan'        => 'Edit loan',
    'editLoans'       => 'Edit loan',
    'newLoans'        => 'New loan',
    'saveLoan'        => 'Save loan',
    'backToLoans'     => 'Back to loans',
    
    // Basic fields
    'id'              => 'ID',
    'loanType'        => 'Loan type',
    'principalAmount' => 'Principal amount',
    'interestRate'    => 'Interest rate',
    'monthlyPayment'  => 'Monthly payment',
    'totalInstallments' => 'Total installments',
    'startDate'       => 'Start date',
    'endDate'         => 'End date',
    'loanDuration'    => 'Loan duration',
    'totalAmount'     => 'Total amount',
    'remainingAmount' => 'Remaining amount',
    'paidAmount'      => 'Paid amount',
    'financialSummary' => 'Loan financial summary',
    'annual'          => 'Annual',
    
    // Loan Types
    'shortTermLoan'   => 'Short-term loan',
    'longTermLoan'    => 'Long-term loan',
    'emergencyAdvance' => 'Emergency advance',
    
    // Status values
    'status'          => 'Status',
    'createdAt'       => 'Created at',
    'active'          => 'Active',
    'paid'            => 'Paid',
    'defaulted'       => 'Defaulted',
    'pending'         => 'Pending',
    'approved'        => 'Approved',
    'rejected'        => 'Rejected',
    
    // Actions
    'approve'         => 'Approve',
    'reject'          => 'Reject',
    'cancel'          => 'Cancel',
    'actions'         => 'Actions',
    'view'            => 'View',
    'edit'            => 'Edit',
    'delete'          => 'Delete',
    'confirmDelete'   => 'Are you sure you want to delete this loan?',
    'noLoansFound'    => 'No loans found',
    
    // Employee info
    'employee'        => 'Employee',
    'employeeName'    => 'Employee name',
    'employeeNumber'  => 'Employee number',
    
    // Timestamps and user info
    'createdAt'       => 'Created at',
    'updatedAt'       => 'Updated at',
    'createdBy'       => 'Created by',
    'updatedBy'       => 'Updated by',
    'actionBy'        => 'Action by',
    'actionAt'        => 'Action at',
    'updated'         => 'Updated',
    
    'loanCreated'     => 'Loan created successfully',
    'loanUpdated'     => 'Loan updated successfully',
    'loanDeleted'     => 'Loan deleted successfully',
    'paymentRecorded' => 'Payment recorded successfully',
    
    'loanNotFound'    => 'Loan not found',
    'accessDenied'    => 'Access denied',
    'invalidAmount'   => 'Invalid amount',
    'insufficientFunds' => 'Insufficient funds',
    
    'calculate'       => 'Calculate',
    'calculator'      => 'Payment calculator',
    'calculation'     => 'Calculation',
    'paymentSchedule' => 'Payment schedule',
    'installmentNumber' => 'Installment #',
    'dueDate'         => 'Due date',
    'amount'          => 'Amount',
    
    'headingLoanType' => 'Loan type',
    'headingStatus'   => 'Status',
    'headingEmployee' => 'Employee',
    'labelDay'        => 'day',
    'labelDays'       => 'days',
    'labelWeek'       => 'week',
    'labelWeeks'      => 'weeks',
    'labelMonth'      => 'month',
    'labelMonths'     => 'months',
    'labelYear'       => 'year',
    'labelAnyTime'    => 'at any time',
    'labelLoans'      => 'Loans',
    'labelLoan'       => 'Loan',
    
    'required'        => 'This field is required',
    'numeric'         => 'This field must be numeric',
    'positive'        => 'This field must be positive',
    'greaterThanZero' => 'This field must be greater than zero',
    
    'select'          => 'Select',
    'employee'        => 'Employee',
    'numberOf'        => 'Number of',
    'monthly'         => 'monthly',
    'payments'        => 'payments',
    'autoCalculated'  => 'Auto-calculated based on principal, interest, and installments',
    'cancel'          => 'Cancel',
    'notAvailable'    => 'N/A',

    // Transactions
    'loanTransactions' => 'Loan transactions',
    'paymentHistory'   => 'Payment history for',
    'backToLoans'      => 'Back to loans',
    'installments'     => 'Installments',
    'paymentTransactions' => 'Payment transactions',
    'transactionDate'  => 'Transaction date',
    'payrollPeriod'    => 'Payroll period',
    'paymentAmount'    => 'Payment amount',
    'principalPaid'    => 'Principal paid',
    'interestPaid'     => 'Interest paid',
    'remainingBalance' => 'Remaining balance',
    'type'             => 'Type',
    'noTransactionsFound' => 'No transactions found for this loan.',
    'totals'           => 'Totals:',
    'searchTransactions' => 'Search transactions:',
    'showTransactionsPerPage' => 'Show _MENU_ transactions per page',
    'showingTransactions' => 'Showing _START_ to _END_ of _TOTAL_ transactions',
    'months'           => 'months',

    // Index page - Statistics
    'totalLoans'       => 'Total loans',
    'activeLoans'      => 'Active loans',
    'paidLoans'        => 'Paid loans',
    'defaultedLoans'   => 'Defaulted loans',
    'totalPrincipal'   => 'Total principal',

    // Index page - Search and Filters
    'searchLoans'      => 'Search loans...',
    'filters'          => 'Filters',
    'loanStatus'       => 'Loan status',
    'allStatuses'      => 'All statuses',
    'allTypes'         => 'All types',
    'clearFilters'     => 'Clear filters',

    // Index page - Table headers
    'employee'         => 'Employee',
    'actions'          => 'Actions',
    'transactions'     => 'Transactions',

    // DataTable language
    'searchPlaceholder' => 'Search loans...',
    'showRecordsPerPage' => 'Show _MENU_ records per page',
    'showingRecords'   => 'Showing _START_ to _END_ of _TOTAL_ records',
    'first'            => 'First',
    'last'             => 'Last',
    'next'             => 'Next',
    'previous'         => 'Previous',

    'recycler'        => [
        'label'   => 'Loans',
        'columns' => [
            'id'              => 'ID',
            'employee_name'   => 'Employee name',
            'loan_type'       => 'Loan type',
            'principal_amount' => 'Principal amount',
            'status'          => 'Status',
            'deleted_at'      => 'Deleted at',
        ],
    ],
];