<?php

namespace Yves\TokenMeterPhp;

class TokenOrganizer
{
	const LENGTH_DEVICE_ID = 7;
	const LENGTH_AMOUNT = 6;
	const LENGTH_ID = 4;
	const LENGTH_ORDER = 2;
	const LENGTH_KEY = 1;

	public static $OrderKey = "order";
	public static $DeviceIdKey = "device_id";
	public static $AmountKey = "amount";
	public static $KeyKey = "key";
	public static $IdKey = "id";

	public function __construct()
	{
	}

	public function decode($token, &$id, &$amount, &$order, &$key, &$device_id)
	{
		StringClass::substring($token, $order, 0, 2);

		$stepOrderStruct = $this->stepOrders($order);
		$next = 0;

		for ($i = 0; $i < 5; $i++) {
			$step = $stepOrderStruct[$i];

			if ($step === self::$IdKey) {
				StringClass::substring($token, $id, $next, self::LENGTH_ID);
				$next += self::LENGTH_ID;
			} else {
				if ($step === self::$OrderKey) {
					StringClass::substring($token, $order, $next, self::LENGTH_ORDER);
					$next += self::LENGTH_ORDER;
				} else {
					if ($step === self::$AmountKey) {
						StringClass::substring($token, $amount, $next, self::LENGTH_AMOUNT);
						$next += self::LENGTH_AMOUNT;
					} else {
						if ($step === self::$DeviceIdKey) {
							StringClass::substring($token, $device_id, $next, self::LENGTH_DEVICE_ID);
							$next += self::LENGTH_DEVICE_ID;
						} else {
							if ($step === self::$KeyKey) {
								StringClass::substring($token, $key, $next, self::LENGTH_KEY);
								$next += self::LENGTH_KEY;
							}
						}
					}
				}
			}
		}
	}

	public static function encode($token)
	{
		$result = "";
		return self::getArray($token, $result);
	}

	public static function getArray($token, &$result)
	{
		$order = $token->getOrder();
		$tokenOrganizer = new TokenOrganizer();
		$stepOrderStruct = $tokenOrganizer->stepOrders($order);

		for ($i = 0; $i < 5; $i++) {
			$step = $stepOrderStruct[$i];

			if ($step === self::$IdKey) {
				StringClass::append($result, $token->getId());
			} else {
				if ($step === self::$OrderKey) {
					StringClass::append($result, $token->getOrder());
				} else {
					if ($step === self::$AmountKey) {
						StringClass::append($result, $token->getAmount());
					} else {
						if ($step === self::$DeviceIdKey) {
							StringClass::append($result, $token->getDeviceId());
						} else {
							if ($step === self::$KeyKey) {
								StringClass::append($result, $token->getKey());
							}
						}
					}
				}
			}
		}

		return $result;
	}

	public function stepOrders($order)
	{
		$stp = array();

		switch ($order) {
			case "01":
				$stp = array(
					self::$OrderKey,
					self::$DeviceIdKey,
					self::$AmountKey,
					self::$KeyKey,
					self::$IdKey
				);
				break;
			case "02":
				$stp = array(
					self::$OrderKey,
					self::$AmountKey,
					self::$DeviceIdKey,
					self::$KeyKey,
					self::$IdKey
				);
				break;
			case "03":
				$stp = array(
					self::$OrderKey,
					self::$AmountKey,
					self::$DeviceIdKey,
					self::$IdKey,
					self::$KeyKey
				);
				break;
			case "04":
				$stp = array(
					self::$OrderKey,
					self::$AmountKey,
					self::$IdKey,
					self::$DeviceIdKey,
					self::$KeyKey
				);
				break;
			case "05":
				$stp = array(
					self::$OrderKey,
					self::$AmountKey,
					self::$IdKey,
					self::$KeyKey,
					self::$DeviceIdKey
				);
				break;
			case "06":
				$stp = array(
					self::$OrderKey,
					self::$IdKey,
					self::$AmountKey,
					self::$KeyKey,
					self::$DeviceIdKey
				);
				break;
			case "07":
				$stp = array(
					self::$OrderKey,
					self::$IdKey,
					self::$KeyKey,
					self::$AmountKey,
					self::$DeviceIdKey
				);
				break;
			case "08":
				$stp = array(
					self::$OrderKey,
					self::$IdKey,
					self::$DeviceIdKey,
					self::$KeyKey,
					self::$AmountKey
				);
				break;
			case "09":
				$stp = array(
					self::$OrderKey,
					self::$IdKey,
					self::$DeviceIdKey,
					self::$AmountKey,
					self::$KeyKey
				);
				break;
			case "10":
				$stp = array(
					self::$OrderKey,
					self::$DeviceIdKey,
					self::$AmountKey,
					self::$IdKey,
					self::$KeyKey
				);
				break;
			case "11":
				$stp = array(
					self::$OrderKey,
					self::$DeviceIdKey,
					self::$IdKey,
					self::$AmountKey,
					self::$KeyKey
				);
				break;
			case "12":
				$stp = array(
					self::$OrderKey,
					self::$DeviceIdKey,
					self::$KeyKey,
					self::$IdKey,
					self::$AmountKey
				);
				break;
			case "13":
				$stp = array(
					self::$OrderKey,
					self::$KeyKey,
					self::$IdKey,
					self::$AmountKey,
					self::$DeviceIdKey
				);
				break;
			case "14":
				$stp = array(
					self::$OrderKey,
					self::$KeyKey,
					self::$IdKey,
					self::$DeviceIdKey,
					self::$AmountKey
				);
				break;
			case "15":
				$stp = array(
					self::$OrderKey,
					self::$KeyKey,
					self::$AmountKey,
					self::$IdKey,
					self::$DeviceIdKey
				);
				break;
			case "16":
				$stp = array(
					self::$OrderKey,
					self::$KeyKey,
					self::$DeviceIdKey,
					self::$AmountKey,
					self::$IdKey
				);
				break;
			default:
				$stp = array(
					self::$OrderKey,
					self::$DeviceIdKey,
					self::$AmountKey,
					self::$KeyKey,
					self::$IdKey
				);
				break;
		}

		return $stp;
	}
}