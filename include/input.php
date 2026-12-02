<?php

/**
 * Sanitize a scalar string for storage/comparison (replaces deprecated FILTER_SANITIZE_STRING).
 */
function input_string(mixed $value): string
{
	if (!is_string($value)) {
		return '';
	}
	$value = strip_tags($value);
	return trim($value);
}