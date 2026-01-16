<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= esc($item->title ?? $item->code ?? '') ?> - <?= lang('Items.specifications') ?></title>
    <style>
        /* Layout adapted to align with FinancialDocuments\quote_print.php */
        body {
            font-family: 'Times New Roman', serif;
            font-size: 11pt;
            color: #000000;
            background-color: #ffffff;
        }

        .print-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .invoice-container {
            font-family: 'Times New Roman', serif;
            color: #000000;
            max-width: 800px;
            margin: 0 auto;
        }

        .invoice-table {
            border-collapse: collapse;
            width: 100%;
            mso-padding-alt: 0pt 5.4pt 0pt 5.4pt;
        }

        .invoice-table td {
            padding: 0pt 5.3858267716535435pt;
        }

        .bg-white {
            background-color: #ffffff;
        }

        .bg-gray {
            background-color: #cccccc;
        }

        .company-logo {
            max-width: 100%;
        }

        .border-all {
            border: 2.25pt solid #000000;
        }

        .border-left {
            border-left: 2.25pt solid #000000;
        }

        .border-right {
            border-right: 2.25pt solid #000000;
        }

        .border-top {
            border-top: 2.25pt solid #000000;
        }

        .border-bottom {
            border-bottom: 2.25pt solid #000000;
        }

        .border-thin {
            border: 0.5pt solid #000000;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-justify {
            text-align: justify;
        }

        .company-name {
            font-size: 14pt;
            font-weight: bold;
        }

        .document-title {
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
        }

        .specs-heading {
            font-size: 11pt;
            font-weight: bold;
            margin: 12pt 0 6pt 0;
        }

        table.specs-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12pt;
        }

        table.specs-table th,
        table.specs-table td {
            font-family: 'Arial', sans-serif;
            font-size: 11.5pt;
            padding: 4pt 5.3858pt;
            vertical-align: middle;
            border: 0.5pt solid #000000;
        }

        .specs-header-row th {
            background-color: #cccccc;
            font-weight: bold;
            text-transform: uppercase;
        }

        .specs-header-feature {
            width: 45%;
        }

        .specs-header-value {
            width: 55%;
            text-align: left;
        }

        .group-row td {
            background-color: #f1f3f5;
            font-weight: 600;
        }

        .specs-label-cell {
            width: 45%;
        }

        .specs-value-cell {
            width: 55%;
        }

        .print-header {
            margin-bottom: 12pt;
            border-bottom: 0.5pt solid #000000;
            padding-bottom: 6pt;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .print-title {
            font-size: 14pt;
            font-weight: bold;
            margin: 0 0 4pt 0;
        }

        .print-subtitle {
            font-size: 11pt;
            margin: 0;
        }

        .print-meta {
            text-align: right;
            font-size: 9pt;
        }

        .margin-top-0 {
            margin-top: 0pt;
        }

        .margin-bottom-0 {
            margin-bottom: 0pt;
        }

        .margin-left-36 {
            margin-left: 36pt;
        }

        .margin-left-54 {
            margin-left: 54.00000000000001pt;
        }

        .text-indent-36 {
            text-indent: -36pt;
        }

        .margin-top-3 {
            margin-top: 3pt;
        }

        .margin-top-10 {
            margin-top: 10pt;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background-color: #ffffff;
            }

            .print-container {
                padding: 0;
            }
        }
    </style>
</head>
<body onload="window.print();">
<div class="invoice-container">
    <table class="invoice-table">
        <tr style="height:60.75pt;">
            <td width="108" class="bg-white border-left border-top border-bottom">
                <p class="margin-top-0 margin-bottom-0">
                    <b><img class="company-logo" width="62" height="68" src="data:image/png;base64, iVBORw0KGgoAAAANSUhEUgAAAD4AAABECAYAAADZeIbjAAAABmJLR0QA/wD/AP+gvaeTAAAACXBI
WXMAAA7EAAAOxAGVKw4bAAACu0lEQVR4nO2bSa7iMBCGP2dEYst9mgtwhNebFkfgNn0MDoC4DntE
iBTeogntBxkcx6PglxBK5KG+VMWplEHcbjfeUdn9+w/wy6chDvUbQNw9/pd/8FFKCMGEyBUAiT1z
3EgIodUvanBdaIgYfA40RAo+FxoiBDcBDZGBm4KGyMBN6gP+bgoa3OQ9/axgwW1CQ6DgtqEhQHAX
0BAYuCtoCAjcJTQEAu4aGgIA9wENnsF9QYNHcJ/Q4AlcFdpmBdg5eAjQ4Bg8FGhwCB4SNDgCDw0a
HIAnyfgUq9XKKTT830KyIlVPn04nY2OpyprHdcO7K0JsPPOtgKsYmuf5C3RXP1uJjnFwVUOv1+to
v2hKT7rh7RoaDILrQhdFoT3WHBlZ1U16OpoERtc7Ub+d+TZ+jrTB0zQ1aYdzaYGnaUrTNKZtGZTp
e3/y4uYjvG0seJM87uM3cbbm9F5lHVI0pSdThpZlGU/pyZShQggul4uRsYY0G7woCi/3/lzNBq+q
yoQdzjULPEZPt9ICjzW8ZWmBxxresiYnMLY97SqSJqWsKqViVcN1AE1elKAzN5v6gL+bPuDvpgzU
VsumaUjTdLRtW6ho28mFC7mv/M+h5+JG33lVDdnYjpkAbLdbkiQZ/QBKbeR28oTtucfk9+Ou/bOx
R+fQRVGxLwPY7XZ8fX09Tq7XawAOh0PvRMfjUbnuJmd6Jp7FqpEg2/8yRtcf7p7DtWvSKSHf16c9
3zTND5ihOc7nM8vl8nGsYaOAGTspfVd9aLekrmvyPH/po5IRtpKhxzS0U+N0Ve/aJ5siGaS9gLoL
oLbHp9yrcrh3qS/U+1TXNVmWPdpVVUVZlpNstO5xlY1CFcn9suynvxaLxeTxtMGFEJ0fWTK0qTer
vjH3+/2kcax5XCWJUNXQ4tfOs9lsJo0pTL7jxqS3zdW/ARQI+i1UDtdNAAAAAElFTkSuQmCC"/></b>
                </p>
            </td>
            <td width="354" class="bg-gray border-left border-top border-bottom">
                <p class="margin-top-0 margin-bottom-0">&nbsp;</p>
                <p class="margin-top-0 margin-bottom-0"><b>Company Name:</b></p>
                <p class="text-center margin-top-0 margin-bottom-0"><span class="company-name">TEKHAF TRADING PLC</span></p>
            </td>
            <td width="222" colspan="2" class="bg-white border-left border-top border-right" style="border-bottom:0.49997480314960635pt solid #000000;">
                <p class="margin-top-0 margin-bottom-0">Item code: <?= esc($item->code ?? '') ?></p>
            </td>
        </tr>
        <tr style="height:20.699971653543308pt;">
            <td width="108" class="bg-white border-all">
                <p class="text-center margin-top-0 margin-bottom-0">Title:</p>
            </td>
            <td width="354" class="bg-white border-all">
                <p class="text-center margin-top-0 margin-bottom-0 document-title">TECHNICAL SPECIFICATIONS</p>
            </td>
            <td width="114" class="bg-white border-all">
                <p class="text-center margin-top-0 margin-bottom-0">Revision No.00&nbsp;</p>
            </td>
            <td width="108" class="bg-white border-all">
                <p class="text-center margin-top-0 margin-bottom-0">Page 1 of 1</p>
            </td>
        </tr>
    </table>

    <p class="text-right margin-top-3 margin-bottom-0">
        <span>Printed at: <?= date('d/m/Y H:i') ?></span>
    </p>

    <p class="text-justify margin-top-10 margin-bottom-0">
        <span>Item: <?= esc($item->title ?? $item->code ?? '') ?></span>
    </p>

    <?php if (! empty($category)) : ?>
    <p class="text-justify margin-top-0 margin-bottom-0">
        <span>Category: <?= esc($category->name ?? '') ?></span>
    </p>
    <?php endif; ?>

    <ol class="section-title">
        <li>
            <p class="margin-left-54 text-indent-36 text-justify margin-top-0 margin-bottom-0">SPECIFICATIONS</p>
        </li>
    </ol>

    <?php if (! empty($generalParameters) || ! empty($groups)) : ?>
        <h2 class="specs-heading"><?= lang('Items.specifications') ?></h2>

        <table class="specs-table">
            <tr class="specs-header-row">
                <th class="specs-header-feature">FEATURES</th>
                <th class="specs-header-value">
                    <?= esc($item->title ?? $item->code ?? '') ?>
                </th>
            </tr>

            <?php if (! empty($generalParameters)) : ?>
                <tr class="group-row">
                    <td colspan="2"><?= lang('Items.generalParameters') ?></td>
                </tr>
                <?php foreach ($generalParameters as $parameter) : ?>
                    <?php $paramId = (int) $parameter->id; ?>
                    <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                    <?php
                        $rawValue = (string) ($existing->specification_value ?? '');
                        $unit     = (string) ($parameter->measurement_unit ?? '');
                        $valueWithUnit = trim($rawValue . ($unit !== '' ? ' ' . $unit : ''));
                    ?>
                    <?php if ($valueWithUnit !== '') : ?>
                        <tr>
                            <td class="specs-label-cell"><?= esc($parameter->parameter_name) ?></td>
                            <td class="specs-value-cell"><?= esc($valueWithUnit) ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (! empty($groups)) : ?>
                <?php foreach ($groups as $group) : ?>
                    <?php $groupId = (int) ($group->id ?? 0); ?>
                    <?php $groupParameters = $parametersByGroup[$groupId] ?? []; ?>

                    <?php if (! empty($groupParameters)) : ?>
                        <tr class="group-row">
                            <td colspan="2"><?= esc($group->group_name) ?></td>
                        </tr>

                        <?php foreach ($groupParameters as $parameter) : ?>
                            <?php $paramId = (int) $parameter->id; ?>
                            <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                            <?php
                                $rawValue = (string) ($existing->specification_value ?? '');
                                $unit     = (string) ($parameter->measurement_unit ?? '');
                                $valueWithUnit = trim($rawValue . ($unit !== '' ? ' ' . $unit : ''));
                            ?>
                            <?php if ($valueWithUnit !== '') : ?>
                                <tr>
                                    <td class="specs-label-cell"><?= esc($parameter->parameter_name) ?></td>
                                    <td class="specs-value-cell"><?= esc($valueWithUnit) ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    <?php else : ?>
        <p class="print-subtitle"><?= lang('Items.noSpecificationsForItem') ?></p>
    <?php endif; ?>
</div>
</body>
</html>
