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
 * Built from #/$defs/CoverageInsured
 */
class DefsCoverageInsured extends ClassStructure
{
    /** @var string */
    public $insuredPartyID;

    /** @var bool */
    public $primaryInsuredIndicator;

    /** @var bool */
    public $tobaccoUseIndicator;

    /** @var string */
    public $insuredCoverageEffectiveDate;

    /** @var string */
    public $insuredCoverageTerminationDate;

    /** @var DefsProvider */
    public $provider;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->insuredPartyID = Schema::string();
        $properties->primaryInsuredIndicator = Schema::boolean();
        $properties->tobaccoUseIndicator = Schema::boolean();
        $properties->insuredCoverageEffectiveDate = Schema::string();
        $properties->insuredCoverageEffectiveDate->format = "date";
        $properties->insuredCoverageTerminationDate = Schema::string();
        $properties->insuredCoverageTerminationDate->format = "date";
        $properties->provider = DefsProvider::schema();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->insuredPartyID,
            self::names()->primaryInsuredIndicator,
            self::names()->insuredCoverageEffectiveDate,
        );
        $ownerSchema->defs = (object)[
            'Provider' => (object)[
                'properties' => (object)[
                    'providerIdentificationNumberText' => (object)[
                        'type' => 'string',
                    ],
                    'providerName' => (object)[
                        'type' => 'string',
                    ],
                    'existingPatientIndicator' => (object)[
                        'type' => 'boolean',
                    ],
                ],
                'type' => 'object',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/CoverageInsured');
    }

    /**
     * @param string $insuredPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setInsuredPartyID($insuredPartyID)
    {
        $this->insuredPartyID = $insuredPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $primaryInsuredIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPrimaryInsuredIndicator($primaryInsuredIndicator)
    {
        $this->primaryInsuredIndicator = $primaryInsuredIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $tobaccoUseIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTobaccoUseIndicator($tobaccoUseIndicator)
    {
        $this->tobaccoUseIndicator = $tobaccoUseIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $insuredCoverageEffectiveDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setInsuredCoverageEffectiveDate($insuredCoverageEffectiveDate)
    {
        $this->insuredCoverageEffectiveDate = $insuredCoverageEffectiveDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $insuredCoverageTerminationDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setInsuredCoverageTerminationDate($insuredCoverageTerminationDate)
    {
        $this->insuredCoverageTerminationDate = $insuredCoverageTerminationDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsProvider $provider
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setProvider(DefsProvider $provider)
    {
        $this->provider = $provider;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}