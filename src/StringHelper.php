<?php
namespace Yves\TokenMeterPhp;

class StringClass
{
	public static function append(&$string, $data)
	{
		if (is_string($data)) {
			$string .= $data;
		} else {
			$string .= $data;
		}
	}

	public static function length($s)
	{
		return strlen($s);
	}

	public static function equal($first, $sec, &$result)
	{
		$result = ($first === $sec);
	}

	public static function substring($source, &$destination, $beg, $n)
	{
		$destination = substr($source, $beg, $n);
	}
}