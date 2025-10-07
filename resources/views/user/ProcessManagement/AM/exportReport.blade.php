<?php
$filename = 'Assets_management_Report' . date('d-m-Y H:s:i') . '.xlsx';

header("Content-Type: application/vnd.ms-excel");
header("Content-disposition: attachment; filename=" . $filename);

ob_end_clean();

echo
"Asset Id"
    . "\t" . "Asset Class"
    . "\t" . "Asset Category"
    . "\t" . "Asset Name"
    . "\t" . "Serial Number"
    . "\t" . "Make"
    . "\t" . "Model"
    . "\t" . "Status"
    . "\t" . "Confidentiality"
    . "\t" . "Integrity"
    . "\t" . "Availability"
    . "\t" . "Criticality"
    . "\t" . "Required Security Level"
    . "\t" . "Support"
    . "\t" . "Quantity"
    . "\t" . "Renewal Period"
    . "\t" . "Location"
    . "\t" . "Date of Update"
    . "\t" . "Vendor"
    . "\t" . "Purchase Date"
    . "\t" . "Remarks"
    . "\n";
$i = 1;
foreach ($assets as $row) {
    echo
    $i
        . "\t" . $row['asset_class']
        . "\t" . $row['asset_category']
        . "\t" . $row['asset_name']
        . "\t" . $row['serial_number']
        . "\t" . $row['make']
        . "\t" . $row['model']
        . "\t" . $row['status']
        . "\t" . $row['confidentiality']
        . "\t" . $row['integrity']
        . "\t" . $row['availability']
        . "\t" . $row['criticality']
        . "\t" . $row['required_security_level']
        . "\t" . $row['support']
        . "\t" . $row['quantity']
        . "\t" . $row['renewal_period']
        . "\t" . $row['location']
        . "\t" . date('d-m-Y', strtotime($row['date_of_update']))
        . "\t" . $row['vendor']
        . "\t" . date('d-m-Y', strtotime($row['purchase_date']))
        . "\t" . $row['remarks']
        . "\n";
    $i++;
}
