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
 * Built from #/$defs/EmploymentInformationUserDefinedCategory
 */
class DefsEmploymentInformationUserDefinedCategory extends ClassStructure
{
    const GROUP_STRUCTURE = 'GroupStructure';

    const REPORTING = 'Reporting';

    /** @var string */
    public $categoryName;

    /** @var string */
    public $categoryValueString;

    /** @var string */
    public $categoryTypeCode;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->categoryName = Schema::string();
        $properties->categoryValueString = Schema::string();
        $properties->categoryTypeCode = Schema::string();
        $properties->categoryTypeCode->enum = array(
            self::GROUP_STRUCTURE,
            self::REPORTING,
        );
        $properties->categoryTypeCode->setFromRef('#/$defs/CategoryType');
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->categoryName,
        );
        $ownerSchema->defs = (object)[
            'CategoryType' => (object)[
                'enum' => [
                    'GroupStructure',
                    'Reporting',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/EmploymentInformationUserDefinedCategory');
    }

    /**
     * @param string $categoryName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCategoryName($categoryName)
    {
        $this->categoryName = $categoryName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $categoryValueString
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCategoryValueString($categoryValueString)
    {
        $this->categoryValueString = $categoryValueString;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $categoryTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCategoryTypeCode($categoryTypeCode)
    {
        $this->categoryTypeCode = $categoryTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}