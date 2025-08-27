<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayotherParty68ae5ff5e12ec

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayotherParty68ae5ff5e12ec implements JSONModelInterface
{
    

    
        /** @var string */
        protected $otherPartyId;
    
        /** @var string|null */
        protected $otherPartyIndividualTaxpayerIdentificationNumber;
    
        /** @var string|null */
        protected $otherPartyFederalEmployerIdentificationNumber;
    
        /** @var string|null */
        protected $otherPartySocialSecurityNumber;
    
        /** @var string|null */
        protected $otherPartyOrganizationName;
    
        /** @var LDExBEM_2020240913_EmployeeName68ae5ff5dca25|null */
        protected $otherPartyPersonName;
    
        /** @var string */
        protected $otherPartyRelationshipTypeCode;
    
        /** @var string */
        protected $otherPartyTypeCode;
    
        /** @var string|null */
        protected $otherPartyGenderCode;
    
        /** @var string|null */
        protected $otherPartyBirthDate;
    
        /** @var string|null */
        protected $otherPartyHomePhone;
    
        /** @var string|null */
        protected $otherPartyWorkPhone;
    
        /** @var string|null */
        protected $otherPartyMobilePhone;
    
        /** @var LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null */
        protected $otherPartyMailingAddress;
    
        /** @var LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null */
        protected $otherPartyHomeAddress;
    
        /** @var string|null */
        protected $otherPartyHomeEmail;
    
        /** @var string|null */
        protected $otherPartyWorkEmail;
    
        /** @var string[]|null */
        protected $otherPartyEventId;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayotherParty68ae5ff5e12ec constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processOtherPartyId($rawModelDataInput);
            
        
            
                $this->processOtherPartyIndividualTaxpayerIdentificationNumber($rawModelDataInput);
            
        
            
                $this->processOtherPartyFederalEmployerIdentificationNumber($rawModelDataInput);
            
        
            
                $this->processOtherPartySocialSecurityNumber($rawModelDataInput);
            
        
            
                $this->processOtherPartyOrganizationName($rawModelDataInput);
            
        
            
                $this->processOtherPartyPersonName($rawModelDataInput);
            
        
            
                $this->processOtherPartyRelationshipTypeCode($rawModelDataInput);
            
        
            
                $this->processOtherPartyTypeCode($rawModelDataInput);
            
        
            
                $this->processOtherPartyGenderCode($rawModelDataInput);
            
        
            
                $this->processOtherPartyBirthDate($rawModelDataInput);
            
        
            
                $this->processOtherPartyHomePhone($rawModelDataInput);
            
        
            
                $this->processOtherPartyWorkPhone($rawModelDataInput);
            
        
            
                $this->processOtherPartyMobilePhone($rawModelDataInput);
            
        
            
                $this->processOtherPartyMailingAddress($rawModelDataInput);
            
        
            
                $this->processOtherPartyHomeAddress($rawModelDataInput);
            
        
            
                $this->processOtherPartyHomeEmail($rawModelDataInput);
            
        
            
                $this->processOtherPartyWorkEmail($rawModelDataInput);
            
        
            
                $this->processOtherPartyEventId($rawModelDataInput);
            
        

        
            if (count($this->_errorRegistry->getErrors())) {
                throw $this->_errorRegistry;
            }
        

        $this->_rawModelDataInput = $rawModelDataInput;

        
    }

    

    /**
     * Get the raw input used to set up the model
     *
     * @return array
     */
    public function getRawModelDataInput(): array
    {
        return $this->_rawModelDataInput;
    }

    
        
            /**
             * Get the value of otherPartyID.
             *
             * 
             *
             * @return string
             */
            public function getOtherPartyId()
                : string
            {
                

                return $this->otherPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('otherPartyID', $modelData) ? $modelData['otherPartyID'] : $this->otherPartyId;

                

                $this->otherPartyId = $this->validateOtherPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyId
             */
            protected function validateOtherPartyId($value, array $modelData)
            {
                
                    

if (!array_key_exists('otherPartyID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'otherPartyID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyIndividualTaxpayerIdentificationNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyIndividualTaxpayerIdentificationNumber()
                : ?string
            {
                

                return $this->otherPartyIndividualTaxpayerIdentificationNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyIndividualTaxpayerIdentificationNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyIndividualTaxpayerIdentificationNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyIndividualTaxpayerIdentificationNumber', $modelData) && $this->otherPartyIndividualTaxpayerIdentificationNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyIndividualTaxpayerIdentificationNumber', $modelData) ? $modelData['otherPartyIndividualTaxpayerIdentificationNumber'] : $this->otherPartyIndividualTaxpayerIdentificationNumber;

                

                $this->otherPartyIndividualTaxpayerIdentificationNumber = $this->validateOtherPartyIndividualTaxpayerIdentificationNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyIndividualTaxpayerIdentificationNumber
             */
            protected function validateOtherPartyIndividualTaxpayerIdentificationNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyIndividualTaxpayerIdentificationNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyFederalEmployerIdentificationNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyFederalEmployerIdentificationNumber()
                : ?string
            {
                

                return $this->otherPartyFederalEmployerIdentificationNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyFederalEmployerIdentificationNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyFederalEmployerIdentificationNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyFederalEmployerIdentificationNumber', $modelData) && $this->otherPartyFederalEmployerIdentificationNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyFederalEmployerIdentificationNumber', $modelData) ? $modelData['otherPartyFederalEmployerIdentificationNumber'] : $this->otherPartyFederalEmployerIdentificationNumber;

                

                $this->otherPartyFederalEmployerIdentificationNumber = $this->validateOtherPartyFederalEmployerIdentificationNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyFederalEmployerIdentificationNumber
             */
            protected function validateOtherPartyFederalEmployerIdentificationNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyFederalEmployerIdentificationNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartySocialSecurityNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartySocialSecurityNumber()
                : ?string
            {
                

                return $this->otherPartySocialSecurityNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartySocialSecurityNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartySocialSecurityNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartySocialSecurityNumber', $modelData) && $this->otherPartySocialSecurityNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartySocialSecurityNumber', $modelData) ? $modelData['otherPartySocialSecurityNumber'] : $this->otherPartySocialSecurityNumber;

                

                $this->otherPartySocialSecurityNumber = $this->validateOtherPartySocialSecurityNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartySocialSecurityNumber
             */
            protected function validateOtherPartySocialSecurityNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartySocialSecurityNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyOrganizationName.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyOrganizationName()
                : ?string
            {
                

                return $this->otherPartyOrganizationName;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyOrganizationName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyOrganizationName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyOrganizationName', $modelData) && $this->otherPartyOrganizationName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyOrganizationName', $modelData) ? $modelData['otherPartyOrganizationName'] : $this->otherPartyOrganizationName;

                

                $this->otherPartyOrganizationName = $this->validateOtherPartyOrganizationName($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyOrganizationName
             */
            protected function validateOtherPartyOrganizationName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyOrganizationName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyPersonName.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployeeName68ae5ff5dca25|null
             */
            public function getOtherPartyPersonName()
                : ?LDExBEM_2020240913_EmployeeName68ae5ff5dca25
            {
                

                return $this->otherPartyPersonName;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyPersonName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyPersonName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyPersonName', $modelData) && $this->otherPartyPersonName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyPersonName', $modelData) ? $modelData['otherPartyPersonName'] : $this->otherPartyPersonName;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployeeName68ae5ff5dca25($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'otherPartyPersonName',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->otherPartyPersonName = $this->validateOtherPartyPersonName($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyPersonName
             */
            protected function validateOtherPartyPersonName($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyPersonName',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployeeName68ae5ff5dca25)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'otherPartyPersonName',
  1 => 'LDExBEM_2020240913_EmployeeName68ae5ff5dca25',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyRelationshipTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getOtherPartyRelationshipTypeCode()
                : string
            {
                

                return $this->otherPartyRelationshipTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyRelationshipTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyRelationshipTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('otherPartyRelationshipTypeCode', $modelData) ? $modelData['otherPartyRelationshipTypeCode'] : $this->otherPartyRelationshipTypeCode;

                

                $this->otherPartyRelationshipTypeCode = $this->validateOtherPartyRelationshipTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyRelationshipTypeCode
             */
            protected function validateOtherPartyRelationshipTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('otherPartyRelationshipTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'otherPartyRelationshipTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyRelationshipTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Child',
   'Spouse',
   'Sibling',
   'Parent',
   'Grandparent',
   'Grandchild',
   'Fiance',
   'DomesticPartner',
   'Friend',
   'Other',
   'Trust',
   'Husband',
   'Wife',
   'Sister',
   'Brother',
   'Son',
   'Daughter',
   'Uncle',
   'Aunt',
   'MotherInLaw',
   'FatherInLaw',
   'CivilUnionPartner',
   'Father',
   'Mother',
   'Estate',
   'Charity',
   'Cousin',
   'OtherRelative',
   'Self',
   'ExSpouse',
   'Employer',
   'Girlfriend',
   'Boyfriend',
   'Stepdaughter',
   'Stepson',
   'Corporation',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'otherPartyRelationshipTypeCode',
  1 => 
  array (
    0 => 'Child',
    1 => 'Spouse',
    2 => 'Sibling',
    3 => 'Parent',
    4 => 'Grandparent',
    5 => 'Grandchild',
    6 => 'Fiance',
    7 => 'DomesticPartner',
    8 => 'Friend',
    9 => 'Other',
    10 => 'Trust',
    11 => 'Husband',
    12 => 'Wife',
    13 => 'Sister',
    14 => 'Brother',
    15 => 'Son',
    16 => 'Daughter',
    17 => 'Uncle',
    18 => 'Aunt',
    19 => 'MotherInLaw',
    20 => 'FatherInLaw',
    21 => 'CivilUnionPartner',
    22 => 'Father',
    23 => 'Mother',
    24 => 'Estate',
    25 => 'Charity',
    26 => 'Cousin',
    27 => 'OtherRelative',
    28 => 'Self',
    29 => 'ExSpouse',
    30 => 'Employer',
    31 => 'Girlfriend',
    32 => 'Boyfriend',
    33 => 'Stepdaughter',
    34 => 'Stepson',
    35 => 'Corporation',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getOtherPartyTypeCode()
                : string
            {
                

                return $this->otherPartyTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('otherPartyTypeCode', $modelData) ? $modelData['otherPartyTypeCode'] : $this->otherPartyTypeCode;

                

                $this->otherPartyTypeCode = $this->validateOtherPartyTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyTypeCode
             */
            protected function validateOtherPartyTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('otherPartyTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'otherPartyTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Charity',
   'Estate',
   'Person',
   'Trust',
   'Other',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'otherPartyTypeCode',
  1 => 
  array (
    0 => 'Charity',
    1 => 'Estate',
    2 => 'Person',
    3 => 'Trust',
    4 => 'Other',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyGenderCode.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyGenderCode()
                : ?string
            {
                

                return $this->otherPartyGenderCode;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyGenderCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyGenderCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyGenderCode', $modelData) && $this->otherPartyGenderCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyGenderCode', $modelData) ? $modelData['otherPartyGenderCode'] : $this->otherPartyGenderCode;

                

                $this->otherPartyGenderCode = $this->validateOtherPartyGenderCode($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyGenderCode
             */
            protected function validateOtherPartyGenderCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyGenderCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'AllGenders',
   'Female',
   'Male',
   'NonBinary',
   'NotSpecified',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'otherPartyGenderCode',
  1 => 
  array (
    0 => 'AllGenders',
    1 => 'Female',
    2 => 'Male',
    3 => 'NonBinary',
    4 => 'NotSpecified',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyBirthDate.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyBirthDate()
                : ?string
            {
                

                return $this->otherPartyBirthDate;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyBirthDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyBirthDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyBirthDate', $modelData) && $this->otherPartyBirthDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyBirthDate', $modelData) ? $modelData['otherPartyBirthDate'] : $this->otherPartyBirthDate;

                

                $this->otherPartyBirthDate = $this->validateOtherPartyBirthDate($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyBirthDate
             */
            protected function validateOtherPartyBirthDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyBirthDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyHomePhone.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyHomePhone()
                : ?string
            {
                

                return $this->otherPartyHomePhone;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyHomePhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyHomePhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyHomePhone', $modelData) && $this->otherPartyHomePhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyHomePhone', $modelData) ? $modelData['otherPartyHomePhone'] : $this->otherPartyHomePhone;

                

                $this->otherPartyHomePhone = $this->validateOtherPartyHomePhone($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyHomePhone
             */
            protected function validateOtherPartyHomePhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyHomePhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyWorkPhone.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyWorkPhone()
                : ?string
            {
                

                return $this->otherPartyWorkPhone;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyWorkPhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyWorkPhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyWorkPhone', $modelData) && $this->otherPartyWorkPhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyWorkPhone', $modelData) ? $modelData['otherPartyWorkPhone'] : $this->otherPartyWorkPhone;

                

                $this->otherPartyWorkPhone = $this->validateOtherPartyWorkPhone($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyWorkPhone
             */
            protected function validateOtherPartyWorkPhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyWorkPhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyMobilePhone.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyMobilePhone()
                : ?string
            {
                

                return $this->otherPartyMobilePhone;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyMobilePhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyMobilePhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyMobilePhone', $modelData) && $this->otherPartyMobilePhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyMobilePhone', $modelData) ? $modelData['otherPartyMobilePhone'] : $this->otherPartyMobilePhone;

                

                $this->otherPartyMobilePhone = $this->validateOtherPartyMobilePhone($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyMobilePhone
             */
            protected function validateOtherPartyMobilePhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyMobilePhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyMailingAddress.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null
             */
            public function getOtherPartyMailingAddress()
                : ?LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
            {
                

                return $this->otherPartyMailingAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyMailingAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyMailingAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyMailingAddress', $modelData) && $this->otherPartyMailingAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyMailingAddress', $modelData) ? $modelData['otherPartyMailingAddress'] : $this->otherPartyMailingAddress;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'otherPartyMailingAddress',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->otherPartyMailingAddress = $this->validateOtherPartyMailingAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyMailingAddress
             */
            protected function validateOtherPartyMailingAddress($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyMailingAddress',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'otherPartyMailingAddress',
  1 => 'LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyHomeAddress.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null
             */
            public function getOtherPartyHomeAddress()
                : ?LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
            {
                

                return $this->otherPartyHomeAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyHomeAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyHomeAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyHomeAddress', $modelData) && $this->otherPartyHomeAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyHomeAddress', $modelData) ? $modelData['otherPartyHomeAddress'] : $this->otherPartyHomeAddress;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'otherPartyHomeAddress',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->otherPartyHomeAddress = $this->validateOtherPartyHomeAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyHomeAddress
             */
            protected function validateOtherPartyHomeAddress($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyHomeAddress',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'otherPartyHomeAddress',
  1 => 'LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyHomeEmail.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyHomeEmail()
                : ?string
            {
                

                return $this->otherPartyHomeEmail;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyHomeEmail
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyHomeEmail(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyHomeEmail', $modelData) && $this->otherPartyHomeEmail === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyHomeEmail', $modelData) ? $modelData['otherPartyHomeEmail'] : $this->otherPartyHomeEmail;

                

                $this->otherPartyHomeEmail = $this->validateOtherPartyHomeEmail($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyHomeEmail
             */
            protected function validateOtherPartyHomeEmail($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyHomeEmail',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyWorkEmail.
             *
             * 
             *
             * @return string|null
             */
            public function getOtherPartyWorkEmail()
                : ?string
            {
                

                return $this->otherPartyWorkEmail;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyWorkEmail
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyWorkEmail(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyWorkEmail', $modelData) && $this->otherPartyWorkEmail === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyWorkEmail', $modelData) ? $modelData['otherPartyWorkEmail'] : $this->otherPartyWorkEmail;

                

                $this->otherPartyWorkEmail = $this->validateOtherPartyWorkEmail($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyWorkEmail
             */
            protected function validateOtherPartyWorkEmail($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyWorkEmail',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherPartyEventID.
             *
             * 
             *
             * @return string[]|null
             */
            public function getOtherPartyEventId()
                : ?array
            {
                

                return $this->otherPartyEventId;
            }

            

            /**
             * Extract the value, perform validations and set the property otherPartyEventId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherPartyEventId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherPartyEventID', $modelData) && $this->otherPartyEventId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherPartyEventID', $modelData) ? $modelData['otherPartyEventID'] : $this->otherPartyEventId;

                

                $this->otherPartyEventId = $this->validateOtherPartyEventId($value, $modelData);
            }

            /**
             * Execute all validators for the property otherPartyEventId
             */
            protected function validateOtherPartyEventId($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherPartyEventID',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'otherPartyEventID',
  1 => 0,
)));
}

                
                    $this->validateOtherPartyEventId_ArrayItem_68ae5ff5e1adf($value, $modelData);
                

                return $value;
            }
        
    

    private function validateOtherPartyEventId_ArrayItem_68ae5ff5e1adf(&$value, $modelData): void {
                    $invalidItems_7085712955e6f133ec881adaf7a3d0c3 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_7085712955e6f133ec881adaf7a3d0c3, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            

            
                

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array otherPartyEventID',
  1 => 'string',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_7085712955e6f133ec881adaf7a3d0c3[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_7085712955e6f133ec881adaf7a3d0c3[$index])
                ? $invalidItems_7085712955e6f133ec881adaf7a3d0c3[$index][] = $e
                : $invalidItems_7085712955e6f133ec881adaf7a3d0c3[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_7085712955e6f133ec881adaf7a3d0c3);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'otherPartyEventID',
  1 => $invalidItems_7085712955e6f133ec881adaf7a3d0c3,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
