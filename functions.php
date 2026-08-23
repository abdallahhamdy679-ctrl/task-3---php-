<?php

function check_number($value, $min, $max) {

    if (!is_numeric($value)) {
        return "This field must be a number";
    }

    if ($value < $min || $value > $max) {
        return "The number must be between " . $min . " and " . $max;
    }

    return "";
}

function check_text($value, $max) {

    if ($value == "") {
        return "This field is required";
    }

    if (strlen($value) > $max) {
        return "This field is too long, maximum " . $max . " characters";
    }

    return "";
}

?>