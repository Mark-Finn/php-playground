<?php
/**
 * @file ATTENTION!!! The code below was carefully crafted by a mean machine.
 * Please consider to NOT put any emotional human-generated modifications as the splendid AI will throw them away with no mercy.
 */

namespace Mark\PhpPlayground\Swaggest\Example;

use Swaggest\JsonSchema\Constraint\Properties;
use Swaggest\JsonSchema\Schema;
use Swaggest\JsonSchema\Structure\ClassStructure;


/**
 * Built from #/$defs/BeneficiaryGroup
 */
class DefsBeneficiaryGroup extends ClassStructure
{
    /** @var string */
    public $beneficiaryGroupID;

    /** @var DefsBeneficiary[]|array */
    public $beneficiary;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->beneficiaryGroupID = Schema::string();
        $properties->beneficiary = Schema::arr();
        $properties->beneficiary->items = DefsBeneficiary::schema();
        $properties->beneficiary->minItems = 1;
        $properties->beneficiary->defs = (object)[
            'Beneficiary' => (object)[
                'required' => [
                    'beneficiaryPartyID',
                    'beneficiaryPartyTypeCode',
                    'beneficiaryPercent',
                    'beneficiaryTypeCode',
                ],
                'properties' => (object)[
                    'beneficiaryPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'beneficiaryPartyTypeCode' => (object)[
                        '$ref' => '#/$defs/BeneficiaryPartyType',
                    ],
                    'beneficiaryPercent' => (object)[
                        'type' => 'number',
                    ],
                    'beneficiaryTypeCode' => (object)[
                        '$ref' => '#/$defs/BeneficiaryType',
                    ],
                ],
                'type' => 'object',
            ],
            'BeneficiaryPartyType' => (object)[
                'enum' => [
                    'Dependent',
                    'Employee',
                    'OtherParty',
                ],
                'type' => 'string',
            ],
            'BeneficiaryType' => (object)[
                'enum' => [
                    'Primary',
                    'Secondary',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->beneficiaryGroupID,
            self::names()->beneficiary,
        );
        $ownerSchema->defs = (object)[
            'Beneficiary' => (object)[
                'required' => [
                    'beneficiaryPartyID',
                    'beneficiaryPartyTypeCode',
                    'beneficiaryPercent',
                    'beneficiaryTypeCode',
                ],
                'properties' => (object)[
                    'beneficiaryPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'beneficiaryPartyTypeCode' => (object)[
                        '$ref' => '#/$defs/BeneficiaryPartyType',
                    ],
                    'beneficiaryPercent' => (object)[
                        'type' => 'number',
                    ],
                    'beneficiaryTypeCode' => (object)[
                        '$ref' => '#/$defs/BeneficiaryType',
                    ],
                ],
                'type' => 'object',
            ],
            'BeneficiaryPartyType' => (object)[
                'enum' => [
                    'Dependent',
                    'Employee',
                    'OtherParty',
                ],
                'type' => 'string',
            ],
            'BeneficiaryType' => (object)[
                'enum' => [
                    'Primary',
                    'Secondary',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/BeneficiaryGroup');
    }

    /**
     * @param string $beneficiaryGroupID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBeneficiaryGroupID($beneficiaryGroupID)
    {
        $this->beneficiaryGroupID = $beneficiaryGroupID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsBeneficiary[]|array $beneficiary
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBeneficiary($beneficiary)
    {
        $this->beneficiary = $beneficiary;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}