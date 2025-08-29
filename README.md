# Electricity meters Token System in PHP

A PHP implementation of a token encoding/decoding system with encryption capabilities, converted from https://github.com/yvesniyo/Cpp-Token-Encypty-Decrypt-Arduino C++ while maintaining the original logic and structure.

## Overview

This project provides a set of classes for handling tokens that contain various pieces of information (ID, key, amount, device ID, and order). The system can encode tokens into a specific format, encrypt them using a simple substitution cipher, and decode/decrypt them back to their original components.

## Classes

### Token
Represents a token with the following properties:
- `id`: Identifier (4 characters)
- `key`: Security key (1 character)
- `amount`: Transaction amount (6 characters)
- `deviceId`: Device identifier (7 characters)
- `order`: Order pattern (2 characters)

### TokenOrganizer
Handles the encoding and decoding of tokens based on order patterns:
- `decode()`: Extracts token components from an encrypted string
- `encode()`: Combines token components into a formatted string
- `stepOrders()`: Defines 16 different patterns for organizing token components

### Encrypt
Provides simple encryption/decryption using a substitution cipher:
- `encrypt()`: Encodes a token using character substitution
- `decrypt()`: Decodes an encrypted string back to its original form
- `exchange()`: Performs the character substitution (0→9, 1→8, 2→7, etc.)

### StringClass
Utility class for string manipulation:
- `append()`: Appends characters or strings
- `length()`: Returns string length
- `equal()`: Compares two strings
- `substring()`: Extracts a substring

## Usage

```php
use Yves\TokenMeterPhp\Token;

// Create a token and parse an encrypted string
$id = "97499899347416048962";
$token = new Token();
$idId = "";
$keyKey = "";
$amountAmount = "";
$deviceIdDevice = "";
$orderOrder = "";

$token->parse($id, $idId, $amountAmount, $orderOrder, $keyKey, $deviceIdDevice);

// Display the parsed components
echo "Amount = " . $amountAmount . "\n";
echo "Id = " . $idId . "\n";
echo "Key = " . $keyKey . "\n";
echo "Order = " . $orderOrder . "\n";
echo "Device = " . $deviceIdDevice . "\n";
```

## Encryption Method

The system uses a simple substitution cipher where digits are mapped as follows:
- 0 → 9
- 1 → 8
- 2 → 7
- 3 → 6
- 4 → 4
- 5 → 5
- 6 → 3
- 7 → 2
- 8 → 1
- 9 → 0

## Order Patterns

The system supports 16 different patterns for organizing token components, identified by order codes from "01" to "16". Each pattern defines a different arrangement of the five token components (order, device ID, amount, key, and ID).

## Requirements

- PHP 7.0 or higher
- No external dependencies

## File Structure

```
src/
├── Token.php
├── TokenOrganizer.php
├── Encrypt.php
├── StringClass.php
```

## Installation

1. Clone or download the project files
2. Ensure you have PHP installed on your system
3. Then use the example provided above

## Notes

- This is a direct conversion from C++ to PHP, maintaining the original logic
- The encryption method is simple and may not be suitable for security-sensitive applications
- The system uses reference parameters for output values instead of return values in some methods

## License

This project is provided as-is without any specific license. Feel free to use and modify according to your needs.