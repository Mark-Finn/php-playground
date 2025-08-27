<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Itemofarraydependent68ae5ff5e090b

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Itemofarraydependent68ae5ff5e090b implements JSONModelInterface
{
    

    
        /** @var string */
        protected $dependentPartyId;
    
        /** @var string|null */
        protected $dependentIndividualTaxpayerIdentificationNumber;
    
        /** @var string|null */
        protected $dependentSocialSecurityNumber;
    
        /** @var string|null */
        protected $dependentIdentifier;
    
        /** @var LDExBEM_2020240913_EmployeeName68ae5ff5dca25|null */
        protected $dependentName;
    
        /** @var string */
        protected $dependentRelationshipTypeCode;
    
        /** @var string|null */
        protected $dependentGenderCode;
    
        /** @var string */
        protected $dependentBirthDate;
    
        /** @var string|null */
        protected $dependentHomePhone;
    
        /** @var string|null */
        protected $dependentWorkPhone;
    
        /** @var string|null */
        protected $dependentMobilePhone;
    
        /** @var LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null */
        protected $dependentMailingAddress;
    
        /** @var string|null */
        protected $dependentHomeEmail;
    
        /** @var bool|null */
        protected $disabilityIndicator;
    
        /** @var string|null */
        protected $studentStatusCode;
    
        /** @var string|null */
        protected $dependentTobaccoUseCode;
    
        /** @var string[]|null */
        protected $dependentEventId;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Itemofarraydependent68ae5ff5e090b constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processDependentPartyId($rawModelDataInput);
            
        
            
                $this->processDependentIndividualTaxpayerIdentificationNumber($rawModelDataInput);
            
        
            
                $this->processDependentSocialSecurityNumber($rawModelDataInput);
            
        
            
                $this->processDependentIdentifier($rawModelDataInput);
            
        
            
                $this->processDependentName($rawModelDataInput);
            
        
            
                $this->processDependentRelationshipTypeCode($rawModelDataInput);
            
        
            
                $this->processDependentGenderCode($rawModelDataInput);
            
        
            
                $this->processDependentBirthDate($rawModelDataInput);
            
        
            
                $this->processDependentHomePhone($rawModelDataInput);
            
        
            
                $this->processDependentWorkPhone($rawModelDataInput);
            
        
            
                $this->processDependentMobilePhone($rawModelDataInput);
            
        
            
                $this->processDependentMailingAddress($rawModelDataInput);
            
        
            
                $this->processDependentHomeEmail($rawModelDataInput);
            
        
            
                $this->processDisabilityIndicator($rawModelDataInput);
            
        
            
                $this->processStudentStatusCode($rawModelDataInput);
            
        
            
                $this->processDependentTobaccoUseCode($rawModelDataInput);
            
        
            
                $this->processDependentEventId($rawModelDataInput);
            
        

        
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
             * Get the value of dependentPartyID.
             *
             * 
             *
             * @return string
             */
            public function getDependentPartyId()
                : string
            {
                

                return $this->dependentPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentPartyId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('dependentPartyID', $modelData) ? $modelData['dependentPartyID'] : $this->dependentPartyId;

                

                $this->dependentPartyId = $this->validateDependentPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentPartyId
             */
            protected function validateDependentPartyId($value, array $modelData)
            {
                
                    

if (!array_key_exists('dependentPartyID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'dependentPartyID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentIndividualTaxpayerIdentificationNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentIndividualTaxpayerIdentificationNumber()
                : ?string
            {
                

                return $this->dependentIndividualTaxpayerIdentificationNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentIndividualTaxpayerIdentificationNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentIndividualTaxpayerIdentificationNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentIndividualTaxpayerIdentificationNumber', $modelData) && $this->dependentIndividualTaxpayerIdentificationNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentIndividualTaxpayerIdentificationNumber', $modelData) ? $modelData['dependentIndividualTaxpayerIdentificationNumber'] : $this->dependentIndividualTaxpayerIdentificationNumber;

                

                $this->dependentIndividualTaxpayerIdentificationNumber = $this->validateDependentIndividualTaxpayerIdentificationNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentIndividualTaxpayerIdentificationNumber
             */
            protected function validateDependentIndividualTaxpayerIdentificationNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentIndividualTaxpayerIdentificationNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentSocialSecurityNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentSocialSecurityNumber()
                : ?string
            {
                

                return $this->dependentSocialSecurityNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentSocialSecurityNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentSocialSecurityNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentSocialSecurityNumber', $modelData) && $this->dependentSocialSecurityNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentSocialSecurityNumber', $modelData) ? $modelData['dependentSocialSecurityNumber'] : $this->dependentSocialSecurityNumber;

                

                $this->dependentSocialSecurityNumber = $this->validateDependentSocialSecurityNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentSocialSecurityNumber
             */
            protected function validateDependentSocialSecurityNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentSocialSecurityNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentIdentifier()
                : ?string
            {
                

                return $this->dependentIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentIdentifier', $modelData) && $this->dependentIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentIdentifier', $modelData) ? $modelData['dependentIdentifier'] : $this->dependentIdentifier;

                

                $this->dependentIdentifier = $this->validateDependentIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentIdentifier
             */
            protected function validateDependentIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentName.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployeeName68ae5ff5dca25|null
             */
            public function getDependentName()
                : ?LDExBEM_2020240913_EmployeeName68ae5ff5dca25
            {
                

                return $this->dependentName;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentName', $modelData) && $this->dependentName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentName', $modelData) ? $modelData['dependentName'] : $this->dependentName;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployeeName68ae5ff5dca25($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'dependentName',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->dependentName = $this->validateDependentName($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentName
             */
            protected function validateDependentName($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentName',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployeeName68ae5ff5dca25)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'dependentName',
  1 => 'LDExBEM_2020240913_EmployeeName68ae5ff5dca25',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentRelationshipTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getDependentRelationshipTypeCode()
                : string
            {
                

                return $this->dependentRelationshipTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentRelationshipTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentRelationshipTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('dependentRelationshipTypeCode', $modelData) ? $modelData['dependentRelationshipTypeCode'] : $this->dependentRelationshipTypeCode;

                

                $this->dependentRelationshipTypeCode = $this->validateDependentRelationshipTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentRelationshipTypeCode
             */
            protected function validateDependentRelationshipTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('dependentRelationshipTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'dependentRelationshipTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentRelationshipTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'AdultDependent',
   'Child',
   'CollateralDependent',
   'CustodialGrandchild',
   'FormerSpouseOrPartner',
   'Grandchild',
   'Partner',
   'Spouse',
   'Stepchild',
   'Other',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'dependentRelationshipTypeCode',
  1 => 
  array (
    0 => 'AdultDependent',
    1 => 'Child',
    2 => 'CollateralDependent',
    3 => 'CustodialGrandchild',
    4 => 'FormerSpouseOrPartner',
    5 => 'Grandchild',
    6 => 'Partner',
    7 => 'Spouse',
    8 => 'Stepchild',
    9 => 'Other',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentGenderCode.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentGenderCode()
                : ?string
            {
                

                return $this->dependentGenderCode;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentGenderCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentGenderCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentGenderCode', $modelData) && $this->dependentGenderCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentGenderCode', $modelData) ? $modelData['dependentGenderCode'] : $this->dependentGenderCode;

                

                $this->dependentGenderCode = $this->validateDependentGenderCode($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentGenderCode
             */
            protected function validateDependentGenderCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentGenderCode',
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
  0 => 'dependentGenderCode',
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
             * Get the value of dependentBirthDate.
             *
             * 
             *
             * @return string
             */
            public function getDependentBirthDate()
                : string
            {
                

                return $this->dependentBirthDate;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentBirthDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentBirthDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('dependentBirthDate', $modelData) ? $modelData['dependentBirthDate'] : $this->dependentBirthDate;

                

                $this->dependentBirthDate = $this->validateDependentBirthDate($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentBirthDate
             */
            protected function validateDependentBirthDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('dependentBirthDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'dependentBirthDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentBirthDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentHomePhone.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentHomePhone()
                : ?string
            {
                

                return $this->dependentHomePhone;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentHomePhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentHomePhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentHomePhone', $modelData) && $this->dependentHomePhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentHomePhone', $modelData) ? $modelData['dependentHomePhone'] : $this->dependentHomePhone;

                

                $this->dependentHomePhone = $this->validateDependentHomePhone($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentHomePhone
             */
            protected function validateDependentHomePhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentHomePhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentWorkPhone.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentWorkPhone()
                : ?string
            {
                

                return $this->dependentWorkPhone;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentWorkPhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentWorkPhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentWorkPhone', $modelData) && $this->dependentWorkPhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentWorkPhone', $modelData) ? $modelData['dependentWorkPhone'] : $this->dependentWorkPhone;

                

                $this->dependentWorkPhone = $this->validateDependentWorkPhone($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentWorkPhone
             */
            protected function validateDependentWorkPhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentWorkPhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentMobilePhone.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentMobilePhone()
                : ?string
            {
                

                return $this->dependentMobilePhone;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentMobilePhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentMobilePhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentMobilePhone', $modelData) && $this->dependentMobilePhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentMobilePhone', $modelData) ? $modelData['dependentMobilePhone'] : $this->dependentMobilePhone;

                

                $this->dependentMobilePhone = $this->validateDependentMobilePhone($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentMobilePhone
             */
            protected function validateDependentMobilePhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentMobilePhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentMailingAddress.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null
             */
            public function getDependentMailingAddress()
                : ?LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
            {
                

                return $this->dependentMailingAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentMailingAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentMailingAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentMailingAddress', $modelData) && $this->dependentMailingAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentMailingAddress', $modelData) ? $modelData['dependentMailingAddress'] : $this->dependentMailingAddress;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'dependentMailingAddress',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->dependentMailingAddress = $this->validateDependentMailingAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentMailingAddress
             */
            protected function validateDependentMailingAddress($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentMailingAddress',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'dependentMailingAddress',
  1 => 'LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentHomeEmail.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentHomeEmail()
                : ?string
            {
                

                return $this->dependentHomeEmail;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentHomeEmail
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentHomeEmail(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentHomeEmail', $modelData) && $this->dependentHomeEmail === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentHomeEmail', $modelData) ? $modelData['dependentHomeEmail'] : $this->dependentHomeEmail;

                

                $this->dependentHomeEmail = $this->validateDependentHomeEmail($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentHomeEmail
             */
            protected function validateDependentHomeEmail($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentHomeEmail',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of disabilityIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getDisabilityIndicator()
                : ?bool
            {
                

                return $this->disabilityIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property disabilityIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDisabilityIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('disabilityIndicator', $modelData) && $this->disabilityIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('disabilityIndicator', $modelData) ? $modelData['disabilityIndicator'] : $this->disabilityIndicator;

                

                $this->disabilityIndicator = $this->validateDisabilityIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property disabilityIndicator
             */
            protected function validateDisabilityIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'disabilityIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of studentStatusCode.
             *
             * 
             *
             * @return string|null
             */
            public function getStudentStatusCode()
                : ?string
            {
                

                return $this->studentStatusCode;
            }

            

            /**
             * Extract the value, perform validations and set the property studentStatusCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processStudentStatusCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('studentStatusCode', $modelData) && $this->studentStatusCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('studentStatusCode', $modelData) ? $modelData['studentStatusCode'] : $this->studentStatusCode;

                

                $this->studentStatusCode = $this->validateStudentStatusCode($value, $modelData);
            }

            /**
             * Execute all validators for the property studentStatusCode
             */
            protected function validateStudentStatusCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'studentStatusCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'FullTime',
   'PartTime',
   'NonStudent',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'studentStatusCode',
  1 => 
  array (
    0 => 'FullTime',
    1 => 'PartTime',
    2 => 'NonStudent',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentTobaccoUseCode.
             *
             * 
             *
             * @return string|null
             */
            public function getDependentTobaccoUseCode()
                : ?string
            {
                

                return $this->dependentTobaccoUseCode;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentTobaccoUseCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentTobaccoUseCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentTobaccoUseCode', $modelData) && $this->dependentTobaccoUseCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentTobaccoUseCode', $modelData) ? $modelData['dependentTobaccoUseCode'] : $this->dependentTobaccoUseCode;

                

                $this->dependentTobaccoUseCode = $this->validateDependentTobaccoUseCode($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentTobaccoUseCode
             */
            protected function validateDependentTobaccoUseCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentTobaccoUseCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'N',
   'Y',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'dependentTobaccoUseCode',
  1 => 
  array (
    0 => 'N',
    1 => 'Y',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependentEventID.
             *
             * 
             *
             * @return string[]|null
             */
            public function getDependentEventId()
                : ?array
            {
                

                return $this->dependentEventId;
            }

            

            /**
             * Extract the value, perform validations and set the property dependentEventId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependentEventId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependentEventID', $modelData) && $this->dependentEventId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependentEventID', $modelData) ? $modelData['dependentEventID'] : $this->dependentEventId;

                

                $this->dependentEventId = $this->validateDependentEventId($value, $modelData);
            }

            /**
             * Execute all validators for the property dependentEventId
             */
            protected function validateDependentEventId($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependentEventID',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'dependentEventID',
  1 => 0,
)));
}

                
                    $this->validateDependentEventId_ArrayItem_68ae5ff5e1189($value, $modelData);
                

                return $value;
            }
        
    

    private function validateDependentEventId_ArrayItem_68ae5ff5e1189(&$value, $modelData): void {
                    $invalidItems_b1c7a19fa61a7161cc352c04bdf2097e = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_b1c7a19fa61a7161cc352c04bdf2097e, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            

            
                

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array dependentEventID',
  1 => 'string',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_b1c7a19fa61a7161cc352c04bdf2097e[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_b1c7a19fa61a7161cc352c04bdf2097e[$index])
                ? $invalidItems_b1c7a19fa61a7161cc352c04bdf2097e[$index][] = $e
                : $invalidItems_b1c7a19fa61a7161cc352c04bdf2097e[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_b1c7a19fa61a7161cc352c04bdf2097e);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'dependentEventID',
  1 => $invalidItems_b1c7a19fa61a7161cc352c04bdf2097e,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
