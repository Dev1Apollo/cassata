<?php
$filename = 'Assets_management_hardware_Report' . date('d-m-Y H:s:i') . '.xlsx';

header("Content-Type: application/vnd.ms-excel");
header("Content-disposition: attachment; filename=" . $filename);

ob_end_clean();

echo
"S.No."
    . "\t" . "Category"
    . "\t" . "Sub-Category"
    . "\t" . "Hostname"
    . "\t" . "Serial Number"
    . "\t" . "Status"
    . "\t" . "Sub-Status"
    . "\t" . "Make"
    . "\t" . "Model"
    . "\t" . "RAM"
    . "\t" . "OS"
    . "\t" . "Insured Y/N"
    . "\t" . "User Name"
    . "\t" . "Location"
    . "\t" . "Date of Update"
    . "\t" . "Vendor"
    . "\t" . "Purchase Date"
    . "\t" . "Purchase Price"
    . "\t" . "Remarks"
    . "\t" . "History 1"
    . "\t" . "History 2"
    . "\t" . "History 3"
    . "\n";
$i = 1;
foreach ($hardwares as $row) {
    echo
    $i
        . "\t" . $row['category']
        . "\t" . $row['sub_category']
        . "\t" . $row['hostname']
        . "\t" . $row['serial_number']
        . "\t" . $row['status']
        . "\t" . $row['sub_status']
        . "\t" . $row['make']
        . "\t" . $row['model']
        . "\t" . $row['RAM']
        . "\t" . $row['OS']
        . "\t" . $row['insured']
        . "\t" . $row['user_name']
        . "\t" . $row['location']
        . "\t" . $row['date_of_update']
        . "\t" . $row['vendor']
        . "\t" . $row['purchase_date']
        . "\t" . $row['purchase_price']
        . "\t" . $row['remarks']
        . "\t" . $row['history_1']
        . "\t" . $row['history_2']
        . "\t" . $row['history_3']
        . "\n";
    $i++;
}
