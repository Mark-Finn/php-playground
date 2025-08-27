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
 * Built from #/$defs/Form
 */
class DefsForm extends ClassStructure
{
    const APPLICATION = 'Application';

    const BENEFICIARY_DESIGNATION = 'BeneficiaryDesignation';

    const COVERAGE_OUTLINE = 'CoverageOutline';

    const DEPENDENT_STATUS_DECLARATION = 'DependentStatusDeclaration';

    const DISCLOSURE = 'Disclosure';

    const EMPLOYEE_CONSENT = 'EmployeeConsent';

    const ENROLLMENT_CONFIRMATION = 'EnrollmentConfirmation';

    const LEAVE_AUTHORIZATION = 'LeaveAuthorization';

    const PAID_TIME_OFF_AUTHORIZATION = 'PaidTimeOffAuthorization';

    const PAYMENT_AUTHORIZATION = 'PaymentAuthorization';

    const REPLACEMENT = 'Replacement';

    const SPOUSAL_CONSENT = 'SpousalConsent';

    const OTHER = 'Other';

    const PDF = 'PDF';

    const IMAGE = 'Image';

    /** @var string */
    public $formID;

    /** @var string */
    public $formName;

    /** @var string */
    public $formNumber;

    /** @var string */
    public $formCreationDate;

    /** @var string */
    public $formCompletionDate;

    /** @var string */
    public $formTypeCode;

    /** @var string */
    public $formDataTypeCode;

    /** @var int[]|array */
    public $formData;

    /** @var string */
    public $formDataGUID;

    /** @var DefsFormSignature[]|array */
    public $formSignature;

    /** @var string[]|array */
    public $formCoverageID;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->formID = Schema::string();
        $properties->formName = Schema::string();
        $properties->formNumber = Schema::string();
        $properties->formCreationDate = Schema::string();
        $properties->formCreationDate->format = "date";
        $properties->formCompletionDate = Schema::string();
        $properties->formCompletionDate->format = "date";
        $properties->formTypeCode = Schema::string();
        $properties->formTypeCode->enum = array(
            self::APPLICATION,
            self::BENEFICIARY_DESIGNATION,
            self::COVERAGE_OUTLINE,
            self::DEPENDENT_STATUS_DECLARATION,
            self::DISCLOSURE,
            self::EMPLOYEE_CONSENT,
            self::ENROLLMENT_CONFIRMATION,
            self::LEAVE_AUTHORIZATION,
            self::PAID_TIME_OFF_AUTHORIZATION,
            self::PAYMENT_AUTHORIZATION,
            self::REPLACEMENT,
            self::SPOUSAL_CONSENT,
            self::OTHER,
        );
        $properties->formTypeCode->setFromRef('#/$defs/FormType');
        $properties->formDataTypeCode = Schema::string();
        $properties->formDataTypeCode->enum = array(
            self::PDF,
            self::IMAGE,
        );
        $properties->formDataTypeCode->setFromRef('#/$defs/FormDataType');
        $properties->formData = Schema::arr();
        $properties->formData->items = Schema::integer();
        $properties->formDataGUID = Schema::string();
        $properties->formSignature = Schema::arr();
        $properties->formSignature->items = DefsFormSignature::schema();
        $properties->formSignature->minItems = 0;
        $properties->formSignature->defs = (object)[
            'FormSignature' => (object)[
                'required' => [
                    'formSignatureID',
                    'formSignatureDate',
                    'formSignatureDataTypeCode',
                ],
                'properties' => (object)[
                    'formSignatureID' => (object)[
                        'type' => 'string',
                    ],
                    'formSignatureDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'formSignatureDataTypeCode' => (object)[
                        '$ref' => '#/$defs/FormSignatureDataType',
                    ],
                    'formSignatureData' => (object)[
                        'items' => (object)[
                            'type' => 'integer',
                        ],
                        'type' => 'array',
                    ],
                    'signedByEmployeePartyID' => (object)[
                        'type' => 'string',
                    ],
                    'signedByDependentPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'signedByProducerPartyID' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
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
        $properties->formCoverageID = Schema::arr();
        $properties->formCoverageID->items = Schema::string();
        $properties->formCoverageID->minItems = 1;
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->formID,
            self::names()->formName,
            self::names()->formCreationDate,
            self::names()->formCompletionDate,
            self::names()->formTypeCode,
            self::names()->formDataTypeCode,
            self::names()->formCoverageID,
        );
        $ownerSchema->defs = (object)[
            'FormType' => (object)[
                'enum' => [
                    'Application',
                    'BeneficiaryDesignation',
                    'CoverageOutline',
                    'DependentStatusDeclaration',
                    'Disclosure',
                    'EmployeeConsent',
                    'EnrollmentConfirmation',
                    'LeaveAuthorization',
                    'PaidTimeOffAuthorization',
                    'PaymentAuthorization',
                    'Replacement',
                    'SpousalConsent',
                    'Other',
                ],
                'type' => 'string',
            ],
            'FormDataType' => (object)[
                'enum' => [
                    'PDF',
                    'Image',
                ],
                'type' => 'string',
            ],
            'FormSignature' => (object)[
                'required' => [
                    'formSignatureID',
                    'formSignatureDate',
                    'formSignatureDataTypeCode',
                ],
                'properties' => (object)[
                    'formSignatureID' => (object)[
                        'type' => 'string',
                    ],
                    'formSignatureDate' => (object)[
                        'type' => 'string',
                        'format' => 'date',
                    ],
                    'formSignatureDataTypeCode' => (object)[
                        '$ref' => '#/$defs/FormSignatureDataType',
                    ],
                    'formSignatureData' => (object)[
                        'items' => (object)[
                            'type' => 'integer',
                        ],
                        'type' => 'array',
                    ],
                    'signedByEmployeePartyID' => (object)[
                        'type' => 'string',
                    ],
                    'signedByDependentPartyID' => (object)[
                        'type' => 'string',
                    ],
                    'signedByProducerPartyID' => (object)[
                        'type' => 'string',
                    ],
                ],
                'type' => 'object',
            ],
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
        $ownerSchema->setFromRef('#/$defs/Form');
    }

    /**
     * @param string $formID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormID($formID)
    {
        $this->formID = $formID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormName($formName)
    {
        $this->formName = $formName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormNumber($formNumber)
    {
        $this->formNumber = $formNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formCreationDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormCreationDate($formCreationDate)
    {
        $this->formCreationDate = $formCreationDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formCompletionDate
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormCompletionDate($formCompletionDate)
    {
        $this->formCompletionDate = $formCompletionDate;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormTypeCode($formTypeCode)
    {
        $this->formTypeCode = $formTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formDataTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormDataTypeCode($formDataTypeCode)
    {
        $this->formDataTypeCode = $formDataTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param int[]|array $formData
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormData($formData)
    {
        $this->formData = $formData;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $formDataGUID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormDataGUID($formDataGUID)
    {
        $this->formDataGUID = $formDataGUID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsFormSignature[]|array $formSignature
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormSignature($formSignature)
    {
        $this->formSignature = $formSignature;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string[]|array $formCoverageID
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setFormCoverageID($formCoverageID)
    {
        $this->formCoverageID = $formCoverageID;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}