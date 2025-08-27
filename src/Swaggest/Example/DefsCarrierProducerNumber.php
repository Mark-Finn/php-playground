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
 * Built from #/$defs/CarrierProducerNumber
 */
class DefsCarrierProducerNumber extends ClassStructure
{
    /** @var string */
    public $carrierProducerNumberID;

    /** @var string */
    public $carrierID;

    /** @var string */
    public $carrierProducerNumber;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->carrierProducerNumberID = Schema::string();
        $properties->carrierID = Schema::string();
        $properties->carrierProducerNumber = Schema::string();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->carrierProducerNumberID,
            self::names()->carrierID,
            self::names()->carrierProducerNumber,
        );
        $ownerSchema->setFromRef('#/$defs/CarrierProducerNumber');
    }

    /**
     * @param string $carrierProducerNumberID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCarrierProducerNumberID($carrierProducerNumberID)
    {
        $this->carrierProducerNumberID = $carrierProducerNumberID;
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

    /**
     * @param string $carrierProducerNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCarrierProducerNumber($carrierProducerNumber)
    {
        $this->carrierProducerNumber = $carrierProducerNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}