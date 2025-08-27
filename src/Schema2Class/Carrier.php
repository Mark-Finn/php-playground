<?php

declare(strict_types=1);

namespace Mark\PhpPlayground\Schema2Class;

class Carrier
{
    /**
     * Schema used to validate input for creating instances of this class
     *
     * @var array
     */
    private static array $schema = [
        'type' => 'object',
        'required' => [
            'carrierID',
            'carrierName',
        ],
        'properties' => [
            'carrierID' => [
                'type' => 'string',
            ],
            'carrierName' => [
                'type' => 'string',
            ],
        ],
    ];

    /**
     * @var string
     */
    private string $carrierID;

    /**
     * @var string
     */
    private string $carrierName;

    /**
     * @param string $carrierID
     * @param string $carrierName
     */
    public function __construct(string $carrierID, string $carrierName)
    {
        $this->carrierID = $carrierID;
        $this->carrierName = $carrierName;
    }

    /**
     * @return string
     */
    public function getCarrierID() : string
    {
        return $this->carrierID;
    }

    /**
     * @return string
     */
    public function getCarrierName() : string
    {
        return $this->carrierName;
    }

    /**
     * @param string $carrierID
     * @return self
     */
    public function withCarrierID(string $carrierID) : self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($carrierID, self::$schema['properties']['carrierID']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->carrierID = $carrierID;

        return $clone;
    }

    /**
     * @param string $carrierName
     * @return self
     */
    public function withCarrierName(string $carrierName) : self
    {
        $validator = new \JsonSchema\Validator();
        $validator->validate($carrierName, self::$schema['properties']['carrierName']);
        if (!$validator->isValid()) {
            throw new \InvalidArgumentException($validator->getErrors()[0]['message']);
        }

        $clone = clone $this;
        $clone->carrierName = $carrierName;

        return $clone;
    }

    /**
     * Builds a new instance from an input array
     *
     * @param array|object $input Input data
     * @param bool $validate Set this to false to skip validation; use at own risk
     * @return Carrier Created instance
     * @throws \InvalidArgumentException
     */
    public static function buildFromInput(array|object $input, bool $validate = true) : Carrier
    {
        $input = is_array($input) ? \JsonSchema\Validator::arrayToObjectRecursive($input) : $input;
        if ($validate) {
            static::validateInput($input);
        }

        $carrierID = $input->{'carrierID'};
        $carrierName = $input->{'carrierName'};

        $obj = new self($carrierID, $carrierName);

        return $obj;
    }

    /**
     * Converts this object back to a simple array that can be JSON-serialized
     *
     * @return array Converted array
     */
    public function toJson() : array
    {
        $output = [];
        $output['carrierID'] = $this->carrierID;
        $output['carrierName'] = $this->carrierName;

        return $output;
    }

    /**
     * Validates an input array
     *
     * @param array|object $input Input data
     * @param bool $return Return instead of throwing errors
     * @return bool Validation result
     * @throws \InvalidArgumentException
     */
    public static function validateInput(array|object $input, bool $return = false) : bool
    {
        $validator = new \JsonSchema\Validator();
        $input = is_array($input) ? \JsonSchema\Validator::arrayToObjectRecursive($input) : $input;
        $validator->validate($input, self::$schema);

        if (!$validator->isValid() && !$return) {
            $errors = array_map(function(array $e): string {
                return $e["property"] . ": " . $e["message"];
            }, $validator->getErrors());
            throw new \InvalidArgumentException(join(", ", $errors));
        }

        return $validator->isValid();
    }

    public function __clone()
    {
    }
}

