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
 * Built from #/$defs/Carrier
 */
class DefsCarrier extends ClassStructure
{
    /** @var string */
    public $carrierID;

    /** @var string */
    public $carrierName;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->carrierID = Schema::string();
        $properties->carrierName = Schema::string();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->carrierID,
            self::names()->carrierName,
        );
        $ownerSchema->setFromRef('#/$defs/Carrier');
    }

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
     * @param string $carrierName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCarrierName($carrierName)
    {
        $this->carrierName = $carrierName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}