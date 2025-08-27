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
 * Built from #/$defs/EmploymentContact
 */
class DefsEmploymentContact extends ClassStructure
{
    const ADDITIONAL_REPORTING_CONTACT = 'AdditionalReportingContact';

    const BENEFITS_COORDINATOR = 'BenefitsCoordinator';

    const REPORTING_MANAGER = 'ReportingManager';

    const UNION_CONTACT = 'UnionContact';

    /** @var string */
    public $contactTypeCode;

    /** @var DefsStructuredPersonName */
    public $contactName;

    /** @var string */
    public $contactSocialSecurityNumber;

    /** @var string */
    public $contactIdentifier;

    /** @var string */
    public $contactEmail;

    /** @var string */
    public $contactOrganizationName;

    /** @var string */
    public $contactPhone;

    /**
     * @param Properties|static $properties
     * @param Schema $ownerSchema
     */
    public static function setUpProperties($properties, Schema $ownerSchema)
    {
        $properties->contactTypeCode = Schema::string();
        $properties->contactTypeCode->enum = array(
            self::ADDITIONAL_REPORTING_CONTACT,
            self::BENEFITS_COORDINATOR,
            self::REPORTING_MANAGER,
            self::UNION_CONTACT,
        );
        $properties->contactTypeCode->setFromRef('#/$defs/ContactType');
        $properties->contactName = DefsStructuredPersonName::schema();
        $properties->contactSocialSecurityNumber = Schema::string();
        $properties->contactIdentifier = Schema::string();
        $properties->contactEmail = Schema::string();
        $properties->contactOrganizationName = Schema::string();
        $properties->contactPhone = Schema::string();
        $ownerSchema->type = Schema::OBJECT;
        $ownerSchema->required = array(
            self::names()->contactTypeCode,
            self::names()->contactName,
        );
        $ownerSchema->defs = (object)[
            'ContactType' => (object)[
                'enum' => [
                    'AdditionalReportingContact',
                    'BenefitsCoordinator',
                    'ReportingManager',
                    'UnionContact',
                ],
                'type' => 'string',
            ],
            'StructuredPersonName' => (object)[
                'properties' => (object)[
                    'prefixCode' => (object)[
                        '$ref' => '#/$defs/Prefix',
                    ],
                    'firstName' => (object)[
                        'type' => 'string',
                    ],
                    'middleName' => (object)[
                        'type' => 'string',
                    ],
                    'lastName' => (object)[
                        'type' => 'string',
                    ],
                    'suffixCode' => (object)[
                        '$ref' => '#/$defs/Suffix',
                    ],
                ],
                'type' => 'object',
            ],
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
        $ownerSchema->setFromRef('#/$defs/EmploymentContact');
    }

    /**
     * @param string $contactTypeCode
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContactTypeCode($contactTypeCode)
    {
        $this->contactTypeCode = $contactTypeCode;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param DefsStructuredPersonName $contactName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContactName(DefsStructuredPersonName $contactName)
    {
        $this->contactName = $contactName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $contactSocialSecurityNumber
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContactSocialSecurityNumber($contactSocialSecurityNumber)
    {
        $this->contactSocialSecurityNumber = $contactSocialSecurityNumber;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $contactIdentifier
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContactIdentifier($contactIdentifier)
    {
        $this->contactIdentifier = $contactIdentifier;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $contactEmail
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContactEmail($contactEmail)
    {
        $this->contactEmail = $contactEmail;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $contactOrganizationName
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContactOrganizationName($contactOrganizationName)
    {
        $this->contactOrganizationName = $contactOrganizationName;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */

    /**
     * @param string $contactPhone
     * @return $this
     * @codeCoverageIgnoreStart
     */
    public function setContactPhone($contactPhone)
    {
        $this->contactPhone = $contactPhone;
        return $this;
    }
    /** @codeCoverageIgnoreEnd */
}