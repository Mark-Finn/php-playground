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
 * Built from #/$defs/StructuredPersonName
 */
class DefsStructuredPersonName extends ClassStructure
{
    const DR = 'Dr';

    const MR = 'Mr';

    const MRS = 'Mrs';

    const MS = 'Ms';

    const REV = 'Rev';

    const JR = 'Jr';

    const SR = 'Sr';

    const II = 'II';

    const III = 'III';

    const IV = 'IV';

    const V = 'V';

    const VI = 'VI';

    const MD = 'MD';

    const DDS = 'DDS';

    const PHD = 'PHD';

    const OTHER = 'Other';

    /** @var string */
    public $prefixCode;

    /** @var string */
    public $firstName;

    /** @var string */
    public $middleName;

    /** @var string */
    public $lastName;

    /** @var string */
    public $suffixCode;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->prefixCode = Schema::string();
        $properties->prefixCode->enum = array(
            self::DR,
            self::MR,
            self::MRS,
            self::MS,
            self::REV,
        );
        $properties->prefixCode->setFromRef('#/$defs/Prefix');
        $properties->firstName = Schema::string();
        $properties->middleName = Schema::string();
        $properties->lastName = Schema::string();
        $properties->suffixCode = Schema::string();
        $properties->suffixCode->enum = array(
            self::JR,
            self::SR,
            self::II,
            self::III,
            self::IV,
            self::V,
            self::VI,
            self::MD,
            self::DDS,
            self::PHD,
            self::OTHER,
        );
        $properties->suffixCode->setFromRef('#/$defs/Suffix');
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->defs = (object)[
            'Prefix' => (object)[
                'enum' => [
                    'Dr',
                    'Mr',
                    'Mrs',
                    'Ms',
                    'Rev',
                ],
                'type' => 'string',
            ],
            'Suffix' => (object)[
                'enum' => [
                    'Jr',
                    'Sr',
                    'II',
                    'III',
                    'IV',
                    'V',
                    'VI',
                    'MD',
                    'DDS',
                    'PHD',
                    'Other',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/StructuredPersonName');
    }

    /**
     * @param string $prefixCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setPrefixCode($prefixCode)
    {
        $this->prefixCode = $prefixCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $firstName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFirstName($firstName)
    {
        $this->firstName = $firstName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $middleName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setMiddleName($middleName)
    {
        $this->middleName = $middleName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $lastName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setLastName($lastName)
    {
        $this->lastName = $lastName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $suffixCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setSuffixCode($suffixCode)
    {
        $this->suffixCode = $suffixCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}