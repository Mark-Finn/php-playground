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
 * Built from #/$defs/Event
 */
class DefsEvent extends ClassStructure
{
    const COVERAGE = 'Coverage';

    const DEMOGRAPHIC = 'Demographic';

    const EMPLOYMENT = 'Employment';

    const ADMINISTRATIVE_CORRECTION = 'AdministrativeCorrection';

    const CANCELLATION = 'Cancellation';

    const CHILD_NO_LONGER_ELIGIBLE = 'ChildNoLongerEligible';

    const CLIENT_TERMINATION = 'ClientTermination';

    const COBRA_ACTIVATION = 'COBRAActivation';

    const COBRA_END_COVERAGE = 'COBRAEndCoverage';

    const INITIAL_ENROLLMENT = 'InitialEnrollment';

    const LATE_ENTRANT = 'LateEntrant';

    const LOSS_OF_SPOUSES_BENEFIT_ELIGIBILITY = 'LossOfSpousesBenefitEligibility';

    const _NEW = 'New';

    const NEW_HIRE_ENROLLMENT = 'NewHireEnrollment';

    const NEW_RETIREE_ENROLLMENT = 'NewRetireeEnrollment';

    const NON_PAYMENT_OF_CONTRIBUTIONS = 'NonPaymentOfContributions';

    const OPEN_ENROLLMENT = 'OpenEnrollment';

    const QUALIFYING_LIFE_EVENT_ENROLLMENT = 'QualifyingLifeEventEnrollment';

    const REENROLLMENT = 'Reenrollment';

    const REINSTATEMENT = 'Reinstatement';

    const RETIREMENT_END_COVERAGE = 'RetirementEndCoverage';

    const ROLLOVER = 'Rollover';

    const COVERAGE_CHANGE = 'CoverageChange';

    const VOLUNTARY_CANCEL = 'VoluntaryCancel';

    const BIRTH_ADOPTION = 'BirthAdoption';

    const DEPENDENT_DEATH = 'DependentDeath';

    const DEPENDENT_REGAINS_ELIGIBILITY = 'DependentRegainsEligibility';

    const DEATH = 'Death';

    const DEMOGRAPHIC_CHANGE = 'DemographicChange';

    const DIVORCE_LEGAL_SEPARATION = 'DivorceLegalSeparation';

    const MARRIAGE = 'Marriage';

    const TOBACCO_CHANGE = 'TobaccoChange';

    const ZIP_LOCATION_CHANGE = 'ZipLocationChange';

    const BENEFIT_CLASS_CHANGE = 'BenefitClassChange';

    const COMMENCE_PAID_FMLA_LEAVE = 'CommencePaidFMLALeave';

    const COMMENCE_PAID_NON_FMLA_LEAVE = 'CommencePaidNonFMLALeave';

    const LOSS_OF_BENEFIT_STATUS = 'LossOfBenefitStatus';

    const REHIRE = 'Rehire';

    const RETIREMENT = 'Retirement';

    const RETURN_FROM_FMLA_LEAVE = 'ReturnFromFMLALeave';

    const INCREASE_IN_COVERAGE = 'IncreaseInCoverage';

    const REDUCTION_IN_COVERAGE = 'ReductionInCoverage';

    const TERMINATION = 'Termination';

    const LONG_TERM_DISABILITY = 'LongTermDisability';

    const NEW_HIRE = 'NewHire';

    const UNKNOWN = 'Unknown';

    const SHORT_TERM_DISABILITY = 'ShortTermDisability';

    const COMMENCE_UNPAID_FMLA_LEAVE = 'CommenceUnpaidFMLALeave';

    const GAIN_OF_BENEFIT_STATUS = 'GainOfBenefitStatus';

    const RETURN_FROM_NON_FMLA_LEAVE = 'ReturnFromNonFMLALeave';

    const AGE_LIMIT_ATTAINED = 'AgeLimitAttained';

    const AGE_RELATED_REDUCTION_IN_COVERAGE = 'AgeRelatedReductionInCoverage';

    const BENEFICIARY_CHANGE = 'BeneficiaryChange';

    const BENEFIT_SELECTION = 'BenefitSelection';

    /** @var string */
    public $eventID;

    /** @var string */
    public $eventTypeCode;

    /** @var string */
    public $eventTypeReasonCode;

    /** @var string */
    public $eventDate;

    /** @var string */
    public $transactionDate;

    /** @var string[]|array */
    public $enrollmentInformationID;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->eventID = Schema::string();
        $properties->eventTypeCode = Schema::string();
        $properties->eventTypeCode->enum = array(
            self::COVERAGE,
            self::DEMOGRAPHIC,
            self::EMPLOYMENT,
        );
        $properties->eventTypeCode->setFromRef('#/$defs/EventType');
        $properties->eventTypeReasonCode = Schema::string();
        $properties->eventTypeReasonCode->enum = array(
            self::ADMINISTRATIVE_CORRECTION,
            self::CANCELLATION,
            self::CHILD_NO_LONGER_ELIGIBLE,
            self::CLIENT_TERMINATION,
            self::COBRA_ACTIVATION,
            self::COBRA_END_COVERAGE,
            self::INITIAL_ENROLLMENT,
            self::LATE_ENTRANT,
            self::LOSS_OF_SPOUSES_BENEFIT_ELIGIBILITY,
            self::_NEW,
            self::NEW_HIRE_ENROLLMENT,
            self::NEW_RETIREE_ENROLLMENT,
            self::NON_PAYMENT_OF_CONTRIBUTIONS,
            self::OPEN_ENROLLMENT,
            self::QUALIFYING_LIFE_EVENT_ENROLLMENT,
            self::REENROLLMENT,
            self::REINSTATEMENT,
            self::RETIREMENT_END_COVERAGE,
            self::ROLLOVER,
            self::COVERAGE_CHANGE,
            self::VOLUNTARY_CANCEL,
            self::BIRTH_ADOPTION,
            self::DEPENDENT_DEATH,
            self::DEPENDENT_REGAINS_ELIGIBILITY,
            self::DEATH,
            self::DEMOGRAPHIC_CHANGE,
            self::DIVORCE_LEGAL_SEPARATION,
            self::MARRIAGE,
            self::TOBACCO_CHANGE,
            self::ZIP_LOCATION_CHANGE,
            self::BENEFIT_CLASS_CHANGE,
            self::COMMENCE_PAID_FMLA_LEAVE,
            self::COMMENCE_PAID_NON_FMLA_LEAVE,
            self::LOSS_OF_BENEFIT_STATUS,
            self::REHIRE,
            self::RETIREMENT,
            self::RETURN_FROM_FMLA_LEAVE,
            self::INCREASE_IN_COVERAGE,
            self::REDUCTION_IN_COVERAGE,
            self::TERMINATION,
            self::LONG_TERM_DISABILITY,
            self::NEW_HIRE,
            self::UNKNOWN,
            self::SHORT_TERM_DISABILITY,
            self::COMMENCE_UNPAID_FMLA_LEAVE,
            self::GAIN_OF_BENEFIT_STATUS,
            self::RETURN_FROM_NON_FMLA_LEAVE,
            self::AGE_LIMIT_ATTAINED,
            self::AGE_RELATED_REDUCTION_IN_COVERAGE,
            self::BENEFICIARY_CHANGE,
            self::BENEFIT_SELECTION,
        );
        $properties->eventTypeReasonCode->setFromRef('#/$defs/EventTypeReason');
        $properties->eventDate = Schema::string();
        $properties->eventDate->format = "date";
        $properties->transactionDate = Schema::string();
        $properties->transactionDate->format = "date";
        $properties->enrollmentInformationID = Schema::arr();
        $properties->enrollmentInformationID->items = Schema::string();
        $properties->enrollmentInformationID->minItems = 0;
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->eventID,
            self::names()->eventTypeCode,
            self::names()->eventTypeReasonCode,
            self::names()->eventDate,
        );
        $ownerSchema->defs = (object)[
            'EventType' => (object)[
                'enum' => [
                    'Coverage',
                    'Demographic',
                    'Employment',
                ],
                'type' => 'string',
            ],
            'EventTypeReason' => (object)[
                'enum' => [
                    'AdministrativeCorrection',
                    'Cancellation',
                    'ChildNoLongerEligible',
                    'ClientTermination',
                    'COBRAActivation',
                    'COBRAEndCoverage',
                    'InitialEnrollment',
                    'LateEntrant',
                    'LossOfSpousesBenefitEligibility',
                    'New',
                    'NewHireEnrollment',
                    'NewRetireeEnrollment',
                    'NonPaymentOfContributions',
                    'OpenEnrollment',
                    'QualifyingLifeEventEnrollment',
                    'Reenrollment',
                    'Reinstatement',
                    'RetirementEndCoverage',
                    'Rollover',
                    'CoverageChange',
                    'VoluntaryCancel',
                    'BirthAdoption',
                    'DependentDeath',
                    'DependentRegainsEligibility',
                    'Death',
                    'DemographicChange',
                    'DivorceLegalSeparation',
                    'Marriage',
                    'TobaccoChange',
                    'ZipLocationChange',
                    'BenefitClassChange',
                    'CommencePaidFMLALeave',
                    'CommencePaidNonFMLALeave',
                    'LossOfBenefitStatus',
                    'Rehire',
                    'Retirement',
                    'ReturnFromFMLALeave',
                    'IncreaseInCoverage',
                    'ReductionInCoverage',
                    'Termination',
                    'LongTermDisability',
                    'NewHire',
                    'Unknown',
                    'ShortTermDisability',
                    'CommenceUnpaidFMLALeave',
                    'GainOfBenefitStatus',
                    'ReturnFromNonFMLALeave',
                    'AgeLimitAttained',
                    'AgeRelatedReductionInCoverage',
                    'BeneficiaryChange',
                    'BenefitSelection',
                ],
                'type' => 'string',
            ],
        ];
        $ownerSchema->setFromRef('#/$defs/Event');
    }

    /**
     * @param string $eventID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEventID($eventID)
    {
        $this->eventID = $eventID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $eventTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEventTypeCode($eventTypeCode)
    {
        $this->eventTypeCode = $eventTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $eventTypeReasonCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEventTypeReasonCode($eventTypeReasonCode)
    {
        $this->eventTypeReasonCode = $eventTypeReasonCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $eventDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEventDate($eventDate)
    {
        $this->eventDate = $eventDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $transactionDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setTransactionDate($transactionDate)
    {
        $this->transactionDate = $transactionDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string[]|array $enrollmentInformationID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setEnrollmentInformationID($enrollmentInformationID)
    {
        $this->enrollmentInformationID = $enrollmentInformationID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}