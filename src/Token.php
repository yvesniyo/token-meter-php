<?php
namespace Yves\TokenMeterPhp;

class Token
{
	private $id, $key, $amount, $deviceId, $order;

	public function __construct($id = "", $key = "", $amount = "", $deviceId = "", $order = "")
	{
		$this->id = $id;
		$this->key = $key;
		$this->amount = $amount;
		$this->deviceId = $deviceId;
		$this->order = $order;
	}

	public function getId()
	{
		return $this->id;
	}

	public function setId($id)
	{
		$this->id = $id;
	}

	public function setKey($key)
	{
		$this->key = $key;
	}

	public function setDeviceId($deviceId)
	{
		$this->deviceId = $deviceId;
	}

	public function setAmount($amount)
	{
		$this->amount = $amount;
	}

	public function setOrder($order)
	{
		$this->order = $order;
	}

	public function getKey()
	{
		return $this->key;
	}

	public function getAmount()
	{
		return $this->amount;
	}

	public function getDeviceId()
	{
		return $this->deviceId;
	}

	public function getOrder()
	{
		return $this->order;
	}

	public function parse($token, &$idId, &$amountAmount, &$orderOrder, &$keyKey, &$deviceIdDevice)
	{
		$encrypt = new Encrypt();
		$decrypted = "";
		$encrypt->decrypt($token, $decrypted);

		$tokenOrganizer = new TokenOrganizer();
		$tokenOrganizer->decode($decrypted, $idId, $amountAmount, $orderOrder, $keyKey, $deviceIdDevice);
	}

	public function getString(&$result)
	{
		$encrypt = new Encrypt();
		$encrypt->encrypt($this, $result);
	}
}