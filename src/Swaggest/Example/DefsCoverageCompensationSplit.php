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
 * Built from #/$defs/CoverageCompensationSplit
 */
class DefsCoverageCompensationSplit extends ClassStructure
{
    /** @var string */
    public $carrierProducerNumberID;

    /** @var float */
    public $compensationSplitPercent;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->carrierProducerNumberID = Schema::string();
        $properties->compensationSplitPercent = Schema::number();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->carrierProducerNumberID,
            self::names()->compensationSplitPercent,
        );
        $ownerSchema->setFromRef('#/$defs/CoverageCompensationSplit');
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
     * @param float $compensationSplitPercent
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCompensationSplitPercent($compensationSplitPercent)
    {
        $this->compensationSplitPercent = $compensationSplitPercent;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}