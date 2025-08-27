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
 * Built from #/$defs/Beneficiary
 */
class DefsBeneficiary extends ClassStructure
{
    const DEPENDENT = 'Dependent';

    const EMPLOYEE = 'Employee';

    const OTHER_PARTY = 'OtherParty';

    const PRIMARY = 'Primary';

    const SECONDARY = 'Secondary';

    /** @var string */
    public $beneficiaryPartyID;

    /** @var string */
    public $beneficiaryPartyTypeCode;

    /** @var float */
    public $beneficiaryPercent;

    /** @var string */
    public $beneficiaryTypeCode;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->beneficiaryPartyID = Schema::string();
        $properties->beneficiaryPartyTypeCode = Schema::string();
        $properties->beneficiaryPartyTypeCode->enum = array(
            self::DEPENDENT,
            self::EMPLOYEE,
            self::OTHER_PARTY,
        );
        $properties->beneficiaryPartyTypeCode->setFromRef('#/$defs/BeneficiaryPartyType');
        $properties->beneficiaryPercent = Schema::number();
        $properties->beneficiaryTypeCode = Schema::string();
        $properties->beneficiaryTypeCode->enum = array(
            self::PRIMARY,
            self::SECONDARY,
        );
        $properties->beneficiaryTypeCode->setFromRef('#/$defs/BeneficiaryType');
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->beneficiaryPartyID,
            self::names()->beneficiaryPartyTypeCode,
            self::names()->beneficiaryPercent,
            self::names()->beneficiaryTypeCode,
        );
        $ownerSchema->defs = (object)[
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
        $ownerSchema->setFromRef('#/$defs/Beneficiary');
    }

    /**
     * @param string $beneficiaryPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBeneficiaryPartyID($beneficiaryPartyID)
    {
        $this->beneficiaryPartyID = $beneficiaryPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $beneficiaryPartyTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBeneficiaryPartyTypeCode($beneficiaryPartyTypeCode)
    {
        $this->beneficiaryPartyTypeCode = $beneficiaryPartyTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param float $beneficiaryPercent
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBeneficiaryPercent($beneficiaryPercent)
    {
        $this->beneficiaryPercent = $beneficiaryPercent;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $beneficiaryTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBeneficiaryTypeCode($beneficiaryTypeCode)
    {
        $this->beneficiaryTypeCode = $beneficiaryTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}