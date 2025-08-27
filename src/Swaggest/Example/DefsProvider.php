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
 * Built from #/$defs/Provider
 */
class DefsProvider extends ClassStructure
{
    /** @var string */
    public $providerIdentificationNumberText;

    /** @var string */
    public $providerName;

    /** @var bool */
    public $existingPatientIndicator;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->providerIdentificationNumberText = Schema::string();
        $properties->providerName = Schema::string();
        $properties->existingPatientIndicator = Schema::boolean();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->setFromRef('#/$defs/Provider');
    }

    /**
     * @param string $providerIdentificationNumberText
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProviderIdentificationNumberText($providerIdentificationNumberText)
    {
        $this->providerIdentificationNumberText = $providerIdentificationNumberText;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $providerName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProviderName($providerName)
    {
        $this->providerName = $providerName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $existingPatientIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setExistingPatientIndicator($existingPatientIndicator)
    {
        $this->existingPatientIndicator = $existingPatientIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}