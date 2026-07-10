<?php
$ukuran_baju = "M";

switch ($ukuran_baju) {
    case "S":
        echo "Ukuran Small (S) dipilih.";
        break;

    case "M":
        echo "Ukuran Medium (M) dipilih.";
        break;

    case "L":
        echo "Ukuran Large (L) dipilih.";
        break;

    case "XL":
        echo "Ukuran Extra Large (XL) dipilih.";
        break;

    default:
        echo "Ukuran baju tidak tersedia.";
}
?>