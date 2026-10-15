<?php
/**
 * Backwards compatibility wrapper: delegate rendering to status_modal.php.
 */
echo view('App\Modules\Inventory\Views\stock_transfers\partial\status_modal', get_defined_vars());