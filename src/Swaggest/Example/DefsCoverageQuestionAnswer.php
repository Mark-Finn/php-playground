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
 * Built from #/$defs/CoverageQuestionAnswer
 */
class DefsCoverageQuestionAnswer extends ClassStructure
{
    /** @var string */
    public $coverageQuestionAnswerID;

    /** @var string */
    public $questionIdentifier;

    /** @var bool */
    public $answerIndicator;

    /** @var string */
    public $answerText;

    /** @var string */
    public $answerPartyID;

    /** @var string */
    public $coverageRiderID;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->coverageQuestionAnswerID = Schema::string();
        $properties->questionIdentifier = Schema::string();
        $properties->answerIndicator = Schema::boolean();
        $properties->answerText = Schema::string();
        $properties->answerPartyID = Schema::string();
        $properties->coverageRiderID = Schema::string();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->coverageQuestionAnswerID,
            self::names()->questionIdentifier,
            self::names()->answerPartyID,
        );
        $ownerSchema->setFromRef('#/$defs/CoverageQuestionAnswer');
    }

    /**
     * @param string $coverageQuestionAnswerID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageQuestionAnswerID($coverageQuestionAnswerID)
    {
        $this->coverageQuestionAnswerID = $coverageQuestionAnswerID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $questionIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setQuestionIdentifier($questionIdentifier)
    {
        $this->questionIdentifier = $questionIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param bool $answerIndicator
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setAnswerIndicator($answerIndicator)
    {
        $this->answerIndicator = $answerIndicator;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $answerText
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setAnswerText($answerText)
    {
        $this->answerText = $answerText;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $answerPartyID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setAnswerPartyID($answerPartyID)
    {
        $this->answerPartyID = $answerPartyID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $coverageRiderID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageRiderID($coverageRiderID)
    {
        $this->coverageRiderID = $coverageRiderID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}