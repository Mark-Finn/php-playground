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
 * Built from #/$defs/FormSignature
 */
class DefsFormSignature extends ClassStructure
{
    const CLICK_TO_SIGN = 'ClickToSign';

    const IMAGE = 'Image';

    const PASSWORD = 'Password';

    const RECORDING = 'Recording';

    const THIRD_PARTY_SIGNATURE = 'ThirdPartySignature';

    const TOPAZ = 'Topaz';

    const VOICE_PRINT = 'VoicePrint';

    /** @var string */
    public $formSignatureID;

    /** @var string */
    public $formSignatureDate;

    /** @var string */
    public $formSignatureDataTypeCode;

    /** @var int[]|array */
    public $formSignatureData;

    /** @var string */
    public $signedByEmployeePartyID;

    /** @var string */
    public $signedByDependentPartyID;

    /** @var string */
    public $signedByProducerPartyID;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->formSignatureID = Schema::string();
        $properties->formSignatureDate = Schema::string();
        $properties->formSignatureDate->format = "date";
        $properties->formSignatureDataTypeCode = Schema::string();
        $properties->formSignatureDataTypeCode->enum = array(
            self::CLICK_TO_SIGN,
            self::IMAGE,
            self::PASSWORD,
            self::RECORDING,
            self::THIRD_PARTY_SIGNATURE,
            self::TOPAZ,
            self::VOICE_PRINT,
        );
        $properties->formSignatureDataTypeCode->setFromRef('#/$defs/FormSignatureDataType');
        $properties->formSignatureData = Schema::arr();
        $properties->formSignatureData->items = Schema::integer();
        $properties->signedByEmployeePartyID = Schema::string();
        $properties->signedByDependentPartyID = Schema::string();
        $properties->signedByProducerPartyID = Schema::string();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->formSignatureID,
            self::names()->formSignatureDate,
            self::names()->formSignatureDataTypeCode,
        );
        $ownerSchema->defs = (object)[
            'FormSignatureDataType' => (object)[
                'enum' => [
                    'ClickToSign',
                    'Image',
                    'Password',
                    'Recording',
                    'ThirdPartySignature',
                    'Topaz',
                    'VoicePrint',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/FormSignature');
    }

    /**
     * @param string $formSignatureID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormSignatureID($formSignatureID)
    {
        $this->formSignatureID = $formSignatureID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formSignatureDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormSignatureDate($formSignatureDate)
    {
        $this->formSignatureDate = $formSignatureDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formSignatureDataTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormSignatureDataTypeCode($formSignatureDataTypeCode)
    {
        $this->formSignatureDataTypeCode = $formSignatureDataTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int[]|array $formSignatureData
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormSignatureData($formSignatureData)
    {
        $this->formSignatureData = $formSignatureData;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $signedByEmployeePartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setSignedByEmployeePartyID($signedByEmployeePartyID)
    {
        $this->signedByEmployeePartyID = $signedByEmployeePartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $signedByDependentPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setSignedByDependentPartyID($signedByDependentPartyID)
    {
        $this->signedByDependentPartyID = $signedByDependentPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $signedByProducerPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setSignedByProducerPartyID($signedByProducerPartyID)
    {
        $this->signedByProducerPartyID = $signedByProducerPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}