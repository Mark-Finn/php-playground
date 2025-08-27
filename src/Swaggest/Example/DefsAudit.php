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
 * Built from #/$defs/Audit
 */
class DefsAudit extends ClassStructure
{
    /** @var string */
    public $auditID;

    /** @var int */
    public $carrierRecordQuantity;

    /** @var int */
    public $employerRecordQuantity;

    /** @var int */
    public $employeeRecordQuantity;

    /** @var int */
    public $dependentRecordQuantity;

    /** @var int */
    public $otherPartyRecordQuantity;

    /** @var int */
    public $beneficiaryGroupRecordQuantity;

    /** @var int */
    public $eventRecordQuantity;

    /** @var int */
    public $coverageRecordQuantity;

    /** @var int */
    public $coverageRiderRecordQuantity;

    /** @var int */
    public $employeeFormRecordQuantity;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->auditID = Schema::string();
        $properties->carrierRecordQuantity = Schema::integer();
        $properties->employerRecordQuantity = Schema::integer();
        $properties->employeeRecordQuantity = Schema::integer();
        $properties->dependentRecordQuantity = Schema::integer();
        $properties->otherPartyRecordQuantity = Schema::integer();
        $properties->beneficiaryGroupRecordQuantity = Schema::integer();
        $properties->eventRecordQuantity = Schema::integer();
        $properties->coverageRecordQuantity = Schema::integer();
        $properties->coverageRiderRecordQuantity = Schema::integer();
        $properties->employeeFormRecordQuantity = Schema::integer();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->setFromRef('#/$defs/Audit');
    }

    /**
     * @param string $auditID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setAuditID($auditID)
    {
        $this->auditID = $auditID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $carrierRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCarrierRecordQuantity($carrierRecordQuantity)
    {
        $this->carrierRecordQuantity = $carrierRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $employerRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmployerRecordQuantity($employerRecordQuantity)
    {
        $this->employerRecordQuantity = $employerRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $employeeRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmployeeRecordQuantity($employeeRecordQuantity)
    {
        $this->employeeRecordQuantity = $employeeRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $dependentRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setDependentRecordQuantity($dependentRecordQuantity)
    {
        $this->dependentRecordQuantity = $dependentRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $otherPartyRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setOtherPartyRecordQuantity($otherPartyRecordQuantity)
    {
        $this->otherPartyRecordQuantity = $otherPartyRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $beneficiaryGroupRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setBeneficiaryGroupRecordQuantity($beneficiaryGroupRecordQuantity)
    {
        $this->beneficiaryGroupRecordQuantity = $beneficiaryGroupRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $eventRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEventRecordQuantity($eventRecordQuantity)
    {
        $this->eventRecordQuantity = $eventRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $coverageRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageRecordQuantity($coverageRecordQuantity)
    {
        $this->coverageRecordQuantity = $coverageRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $coverageRiderRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setCoverageRiderRecordQuantity($coverageRiderRecordQuantity)
    {
        $this->coverageRiderRecordQuantity = $coverageRiderRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int $employeeFormRecordQuantity
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEmployeeFormRecordQuantity($employeeFormRecordQuantity)
    {
        $this->employeeFormRecordQuantity = $employeeFormRecordQuantity;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}