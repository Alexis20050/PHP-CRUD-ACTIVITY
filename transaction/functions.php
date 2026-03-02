<?php
/**
 * Validate that a value is numeric and not negative.
 * @param mixed $value
 * @return bool
 */
function validate_number($value) {
    return is_numeric($value) && $value >= 0;
}

/**
 * Compute total price = price * quantity.
 * @param float $price
 * @param int $qty
 * @return float
 */
function compute_total($price, $qty) {
    return $price * $qty;
}

/**
 * Redirect to a specified page.
 * @param string $url
 */
function redirect($url) {
    header("Location: $url");
    exit;
}
?>