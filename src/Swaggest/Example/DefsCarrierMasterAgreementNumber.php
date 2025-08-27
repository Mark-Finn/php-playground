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
 * Built from #/$defs/CarrierMasterAgreementNumber
 */
class DefsCarrierMasterAgreementNumber extends ClassStructure
{
    /** @var string */
    public $carrierMasterAgreementNumberID;

    /** @var string */
    public $masterAgreementNumber;

    /** @var string */
    public $carrierID;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->carrierMasterAgreementNumberID = Schema::string();
        $properties->masterAgreementNumber = Schema::string();
        $properties->carrierID = Schema::string();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->carrierMasterAgreementNumberID,
            self::names()->masterAgreementNumber,
            self::names()->carrierID,
        );
        $ownerSchema->setFromRef('#/$defs/CarrierMasterAgreementNumber');
    }

    /**
     * @param string $carrierMasterAgreementNumberID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCarrierMasterAgreementNumberID($carrierMasterAgreementNumberID)
    {
        $this->carrierMasterAgreementNumberID = $carrierMasterAgreementNumberID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $masterAgreementNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setMasterAgreementNumber($masterAgreementNumber)
    {
        $this->masterAgreementNumber = $masterAgreementNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $carrierID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCarrierID($carrierID)
    {
        $this->carrierID = $carrierID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}