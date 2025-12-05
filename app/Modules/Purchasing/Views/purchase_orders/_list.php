<?php 
use Bonfire\Users\Models\UserModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionItemModel;

$userModel = new UserModel();
$departmentModel = new DepartmentsModel();
$requisitionItemModel = new PurchaseRequisitionItemModel();
?>

      <div class="table-responsive">
            <table id="purchaseRequisitionsTable" class="table table-sm table-hover" style="width:100%">
            <thead>
                <tr>
                    <th><?= lang('Purchasing.labelRequisitionNumber') ?></th>
                    <th><?= lang('Purchasing.labelRequestDate') ?></th>
                    <th><?= lang('Purchasing.labelQty') ?></th>
                    <th><?= lang('Purchasing.labelRequestedBy') ?></th>
                    <th><?= lang('Purchasing.labelDepartment') ?></th>
                    <th><?= lang('Purchasing.labelPurposeOfRequest') ?></th>
                    <th><?= lang('Purchasing.labelPriority') ?></th>
                    <th><?= lang('Purchasing.labelStatus') ?></th>
                    <th><?= lang('Purchasing.labelAction') ?></th>
                </tr>
            </thead>

                <tbody>

                    <?php foreach ($requisitions as $requisition): ?>

                    <?php

                    $id = $requisition->id;
                    $hashId = $requisition->hash_id;
                    $requestedById = esc($requisition->requested_by);
                    $departmentId = esc($requisition->department_id);

                    $user = $userModel->find($requestedById);
                    $department = $departmentModel->find($departmentId);

                    $requisitionTotalQuantity = $requisitionItemModel->getTotalQuantityByRequisitionId($id);
                    $requisitionTotalQuantity = number_format($requisitionTotalQuantity, 0);

                    // Users
                    if ($requestedById > 0) {

                        $requestedByFullname = $user->first_name . ' ' . $user->last_name;
                        $requestedByFullname = standardize_name($requestedByFullname);
                        
                    } else {
                       
                        $requestedByFullname = 'Undefined';
                    }

                    // Departments
                     if ($departmentId > 0) {

                        $departmentName = shorten_title($department->title);
                                                
                    } else {
                       
                        $departmentName = 'Undefined';
                    }

                    // Purpose
                     if (!empty($requisition->purpose)) {

                        $purpose = esc(ucfirst(shorten_title($requisition->purpose)));

                     } else {
                        $purpose = esc($requisition->purpose);

                     }

                    ?>

                    <tr>
                        <td>

                        <a href="<?= url_to('purchaserequisition-show', $hashId) ?>"> <?= esc($requisition->reference_number) ?></a>
                        </td>                       
                        <td>
                            <?= esc($requisition->request_date) ?>
                        </td>
                         <td>
                            <?= $requisitionTotalQuantity ?>
                        </td>
                       
                        <td><?= $requestedByFullname ?></td>
                        <td><?= $departmentName ?></td>
                        <td><?= $purpose ?></td>
                        <td><?= esc(ucfirst($requisition->priority)) ?></td>
                        <td>
                            <?php 
                                $statusClass = 'badge rounded-pill ';
                                switch ($requisition->approval_status) {
                                    case 'pending':
                                        $statusClass .= 'bg-warning text-dark';
                                        break;
                                    case 'approved':
                                        $statusClass .= 'bg-success';
                                        break;
                                    case 'rejected':
                                        $statusClass .= 'bg-danger';
                                        break;
                                    default:
                                        $statusClass .= 'bg-secondary';
                                }
                            ?>
                            <span class="<?= $statusClass ?>"><?= esc(ucfirst($requisition->approval_status)) ?></span>
                        </td>


                        <td>
                            
                        <?php

                        // Show link
                        if (auth()->user()->can('purchasingrequisitions.view')) {
                            $showLink =
                                "<li><a class='dropdown-item' href='" .
                                url_to('purchaserequisition-show', $hashId) .
                                "'>Show</a></li>";
                        } else {
                            $showLink = null;
                        }

                        // Edit link
                        if (auth()->user()->can('purchasingrequisitions.edit')) {
                            $editLink =
                                "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                                url_to('purchaserequisition-edit', $hashId) .
                                "'>" .
                                lang('Bonfire.edit') .
                                '</a></li>';
                        } else {
                            $editLink = null;
                        }

                        $buttons =
                            "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                            $showLink .
                            $editLink .
                            '</ul></div>';

                        ?>

                        <?= $buttons ?>

                        </td>


                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

       

<script type="text/javascript">
    let purchaseRequisitionsTable;

    $(document).ready(function() {
        purchaseRequisitionsTable = $('#purchaseRequisitionsTable').DataTable({            
           
            order: [[1, 'desc']],
            layout: {
                topStart: {
                    search: {
                        placeholder: '<?= lang('Purchasing.searchPlaceholder') ?? 'Search...' ?>' // Custom search placeholder
                    }
                },
                topEnd: ['pageLength', 'buttons'],
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Purchase requisition lists',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible'
                    }
                }               

            ]
        });


    });
</script>