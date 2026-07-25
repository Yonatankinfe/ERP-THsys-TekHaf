<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= setting('Site.siteName') ?? 'THSys' ?> - Goods Receiving Voucher</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            padding: 15px;
            background-color: #f5f7f9;
            color: #333;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .container {
            max-width: 950px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border: 1px solid #dde1e6;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 12px;
            /*border-bottom: 1px solid #2c5aa0;*/
        }
        
        .logo-section {
            flex: 1;
        }
        
        .company-info {
            flex: 2;
            text-align: center;
        }
                
        .po-info {
            flex: 1;
            text-align: right;
        }

        .logo {
            max-width: 70px;
            height: auto;
        }
        
        h1 {
            font-size: 20px;
            color: #2c5aa0;
            margin-bottom: 8px;
        }
        
        h2 {
            font-size: 16px;
            color: #2c5aa0;
            margin-bottom: 10px;
            padding-bottom: 3px;
            /*border-bottom: 1px solid #eaeef2;*/
        }
        
        .address-block {
            line-height: 1.4;
            margin-bottom: 4px;
            font-size: 13px;
        }
        
        .contact-info {
            margin-top: 4px;
            font-size: 12px;
        }
        
        .two-columns {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .column {
            flex: 1;
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .detail-item {
            margin-bottom: 6px;
        }
        
        .detail-label {
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
            color: #555;
            font-size: 12px;
        }
        
        .detail-value {
            padding: 6px 8px;
            border: 0px solid #e1e5ea;
            background-color: #f9fafb;
            min-height: 32px;
            display: flex;
            align-items: center;
            font-size: 13px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 13px;
        }
        
        th {
            background-color: #2c5aa0;
            color: white;
            padding: 8px;
            text-align: left;
            border: 1px solid #1e3d6d;
            font-weight: 600;
        }
        
        td {
            padding: 8px;
            border: 1px solid #e1e5ea;
        }
        
        tr:nth-child(even) {
            /*background-color: #f9fafb;*/
            background-color: #ffffff;
        }
        
        tfoot td {
            font-weight: bold;
            /*background-color: #eaeef2;*/
            background-color: #ffffff;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #fff;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        .signature-area {
            margin-top: 25px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            padding-top: 40px;

            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
        
         /* Print-specific styles */
        @media print {
            body {
                background: none;
                padding: 5px;
                margin: 0;
                font-size: 12px;
            }
            
            .container {
                box-shadow: none;
                border: none;
                padding: 0;
                margin: 0;
                width: 100%;
            }
            
            .no-print {
                display: none;
            }
            
            /* Ensure table borders print correctly */
            table {
                border: 1px solid #000 !important;
            }
            
            th, td {
                border: 1px solid #000 !important;
                padding: 4px;
            }
            
            /* Avoid page breaks inside tables */
            table {
                page-break-inside: avoid;
            }
            
            /* Ensure header appears on each printed page */
            thead {
                display: table-header-group;
            }
            
            /* Adjust spacing for print */
            .header {
                margin-bottom: 10px;
                padding-bottom: 8px;
            }
            
            h1 {
                font-size: 16px;
            }
            
            h2 {
                font-size: 14px;
            }
        }
        
        .print-btn {
            text-align: center;
            margin-top: 15px;
        }
        
        button {
            padding: 8px 16px;
            background-color: #2c5aa0;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.2s;
        }
        
        button:hover {
            background-color: #1e3d6d;
        }
        
        .compact-table {
            font-size: 12px;
        }
        
        .compact-table th,
        .compact-table td {
            padding: 6px;
        }
        
        .text-small {
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <div class="logo-section">
                <img class="logo" src="<?= base_url('assets/images/logo.jpg') ?>" alt="Company Logo">
            </div>
            <div class="company-info">
                <h1>TEKHAF TRADING PLC</h1>                
                <div class="contact-info">
                    Bole Road, Sur Construction Building 12" Floor<br>
                    Email: procure@tekhaftrading.com
                </div>
            </div>            
            <div class="po-info">
                <h1>Goods Receiving Voucher</h1>
                <div class="detail-item">
                    <span class="detail-label"><?= lang('Purchasing.labelReference') ?><?= lang('Purchasing.colon') ?> <?= $grv->reference_number ?></span>
                    
                </div>
                <div class="detail-item">
                    <span class="detail-label">Receipt date: <?= date('d-m-Y', strtotime($grv->receipt_date)) ?></span>                    
                </div>
            </div>
        </div>
        
        <!-- Two Column Layout -->
        <div class="two-columns">
            
            <div class="column">
                <h2>FROM:</h2>
                <div class="address-block">
                    <?= mb_strtoupper($supplier->name) ?><br>
                    Tel: <?= $supplier->phone ?><br>
                    <?php if (!empty($supplier->primary_email)): ?>
                    Email: <?= $supplier->primary_email ?><br>
                    <?php endif ?>
                    <?= $supplier->address ?><br>
                    
                </div>
            </div>
        </div>
        
        <!-- Order Details Grid -->
        <div class="details-grid" style="display: none;">
            <div class="detail-item">
                <div class="detail-label"><?= lang('Purchasing.labelItemCategory') ?></div>
                <div class="detail-value"><?= esc(mb_strtoupper(remove_underscore($grv->item_type, false))) ?></div>
            </div>            
           
            <div class="detail-item">
                <div class="detail-label"><?= lang('Purchasing.labelSupplierInvoiceNumber') ?></div>
                <div class="detail-value"><?= esc($grv->supplier_delivery_note_number) ?></div>
            </div>
            <div class="detail-item">
                <div class="detail-label"><?= lang('Purchasing.labelTerms') ?></div>
                <div class="detail-value"><?= esc($grv->terms) ?></div>
            </div>

        </div>

        <?php 
        use App\Modules\Vehicles\Models\VehiclesModel;
        use App\Modules\Inventory\Models\WarehouseLocationModel;

        $vehiclesModel = new VehiclesModel();
        $wlModel = new WarehouseLocationModel();
        ?>        
        
        <!-- Items Table -->        
        <table class="compact-table">
            <thead>
                <tr>
                    
                    <th width="16%"><?= lang('Purchasing.labelCode') ?></th>
                    <th width="33%"><?= lang('Purchasing.labelDescription') ?></th>
                    <th width="10%"><?= lang('Purchasing.labelPlateNumberShort') ?></th>
                    <th width="10%"><?= lang('Purchasing.labelUom') ?></th>
                    <th width="22%"><?= lang('Purchasing.labelWarehouse') ?></th>
                    <th width="14%"><?= lang('Purchasing.labelQuantity') ?></th>
                    <th width="16%"><?= lang('Purchasing.labelUnitPrice') ?></th>
                    <th width="14%"><?= lang('Purchasing.labelAmount') ?></th>
                    
                </tr>
            </thead>
            <tbody>

                <?php if (isset($items) && count($items)) : ?>
                <?php $serialNumber = 1; ?>
                <?php foreach ($items as $item) : ?>

              <?php
                $vehicle = $vehiclesModel->find($item->vehicle_id);
                $location = $wlModel->find($item->warehouse_location_id);

              // Plate number
                if (!empty($vehicle)) {
                    // Handle both array and object responses
                    if (is_array($vehicle)) {
                        $plateNumber = isset($vehicle['plate_number']) ? esc($vehicle['plate_number']) : '';
                    } else {
                        $plateNumber = esc($vehicle->plate_number);
                    }
                } else {
                    $plateNumber = '';
                }

                // Location
                if (!empty($location)) {
                    // Handle both array and object responses
                    if (is_array($location)) {
                        $locationName = isset($location['name']) ? esc($location['name']) : 'N/A';
                    } else {
                        $locationName = esc($location->name);
                    }
                } else {
                    $locationName = 'N/A';
                }
              ?>                      
                         
                <?php
                  $itemCode = esc(mb_strtoupper($item->item_code));
                  $itemDescription = esc(mb_strtoupper($item->item_description));
                  $unitOfMeasure = esc(mb_strtoupper($item->unit_of_measure));
                  $quantityOrdered = esc(number_format($item->quantity_ordered, 0));
                  $quantity = esc(number_format($item->quantity_received, 0));
                  $unitPrice = esc(number_format($item->unit_price, 2));
                  $lineTotal = $item->quantity_received * $item->unit_price;
                  $lineTotal = formatDecimal($lineTotal);
                ?>

                <tr>                    
                    <td><?= $itemCode ?></td>
                    <td><?= $itemDescription ?></td>
                    <td><?= $plateNumber ?></td>
                    <td><?= $unitOfMeasure ?></td>
                    <td><?= $locationName ?></td>
                    <td><?= $quantity ?></td>
                    <td><?= $unitPrice ?></td>
                    <td><?= $lineTotal ?></td>
                    
                </tr>

                <?php $serialNumber++; ?>
                <?php endforeach; ?>
                <?php endif; ?>
                            

            </tbody>
            <tfoot>
                <tr>
                    <td colspan="7" style="text-align: right;">SUB TOTAL:</td>
                    <td><?= formatDecimal($grv->sub_total_amount) ?></td>
                </tr>

                <tr>
                    <td colspan="7" style="text-align: right;">VAT - 15%</td>
                    <td><?= formatDecimal($grv->tax_amount) ?></td>
                </tr>

                <tr>
                    <td colspan="7" style="text-align: right;">GRAND TOTAL</td>
                    <td><?= formatDecimal($grv->grand_total_amount) ?></td>
                </tr>                                
            </tfoot>
        </table>
        
        <br>
        <br>
        
        <!-- Signature Area -->
        <div class="signature-area">
            <div class="signature-box">
                <?= lang('Purchasing.labelPreparedBy') ?><?= lang('Purchasing.colon') ?> <?= $creator->first_name ?> <?= $creator->last_name ?>
            </div>

            <div class="signature-box">
                <?= lang('Purchasing.labelCheckedBy') ?><?= lang('Purchasing.colon') ?> 
                    <?php if($grv->status === 'approved' &&  isset($approver)): ?> 
                        <?= $approver->first_name ?> <?= $approver->last_name ?>
                    <?php endif; ?>
            </div>


            <div class="signature-box">
                <?= lang('Purchasing.labelApprovedBy') ?><?= lang('Purchasing.colon') ?> 
                    <?php if($grv->status === 'approved' &&  isset($approver)): ?> 
                        <?= $approver->first_name ?> <?= $approver->last_name ?>
                    <?php endif; ?>
            </div>


        </div>
        
        <!-- Footer -->
        <div class="footer text-small" style="display: none;">
            <p>ZELAKI MANUFACTURING PLC | Bole Road, Sur Construction Building 12" Floor</p>
            <p>+251 95 466 6677 | tender@tekhafaluminium.com | www.tekhafaluminium.com</p>
        </div>
    </div>
    
    <!-- Print Button -->
    <div class="print-btn no-print">
        <button onclick="window.print()"><?= lang('Purchasing.print') ?></button>
    </div>
</body>
</html>