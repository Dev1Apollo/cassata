<?php
$filename = 'Assets_management_software_Report' . date('d-m-Y H:s:i') . '.xlsx';

header("Content-Type: application/vnd.ms-excel");
header("Content-disposition: attachment; filename=" . $filename);

ob_end_clean();

echo
"S.No."
    . "\t" . "Software Name"
    . "\t" . "Description"
    . "\t" . "Website"
    . "\t" . "Vendor"
    . "\t" . "Price"
    . "\t" . "Serial Number"
    . "\t" . "Quantity"
    . "\t" . "Purchase Date"
    . "\t" . "Renewal Date"
    . "\t" . "Renewal Owner"
    . "\t" . "Renewal Method"
    . "\t" . "Renewal Period"
    . "\t" . "Renewal Link"
    . "\t" . "Allocation"
    . "\t" . "Department"
    . "\t" . "Email ID Registered"
    . "\t" . "Remarks"
    . "\t" . "Status"
    . "\n";
$i = 1;
foreach ($softwares as $row) {
    echo
    $i
        . "\t" . $row['software_name']
        . "\t" . $row['description']
        . "\t" . $row['website']
        . "\t" . $row['vendor']
        . "\t" . $row['price']
        . "\t" . $row['serial_number']
        . "\t" . $row['quantity']
        . "\t" . $row['purchase_date']
        . "\t" . $row['renewal_date']
        . "\t" . $row['renewal_owner']
        . "\t" . $row['renewal_method']
        . "\t" . $row['renewal_period']
        . "\t" . $row['renewal_link']
        . "\t" . $row['allocation']
        . "\t" . $row['department']
        . "\t" . $row['email_id_registered']
        . "\t" . $row['remarks']
        . "\t" . $row['status']
        . "\n";
    $i++;
}
