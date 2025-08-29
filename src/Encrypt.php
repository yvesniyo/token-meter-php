<?php
namespace Yves\TokenMeterPhp;

class Encrypt
{
	public function encrypt($token, &$result)
	{
		$tokenString = TokenOrganizer::encode($token);
		$this->exchange($tokenString, $result);
	}

	public function decrypt($token, &$result)
	{
		$this->exchange($token, $result);
	}

	public function exchange($token, &$result)
	{
		$tokenSize = strlen($token);
		$result = "";

		for ($i = 0; $i < $tokenSize; $i++) {
			$x = $token[$i];

			switch ($x) {
				case '0':
					StringClass::append($result, '9');
					break;
				case '1':
					StringClass::append($result, '8');
					break;
				case '2':
					StringClass::append($result, '7');
					break;
				case '3':
					StringClass::append($result, '6');
					break;
				case '4':
					StringClass::append($result, '4');
					break;
				case '5':
					StringClass::append($result, '5');
					break;
				case '6':
					StringClass::append($result, '3');
					break;
				case '7':
					StringClass::append($result, '2');
					break;
				case '8':
					StringClass::append($result, '1');
					break;
				case '9':
					StringClass::append($result, '0');
					break;
				default:
					StringClass::append($result, $x);
					break;
			}
		}
	}
}