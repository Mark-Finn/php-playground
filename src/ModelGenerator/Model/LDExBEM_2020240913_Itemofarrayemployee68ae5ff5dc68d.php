<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Itemofarrayemployee68ae5ff5dc68d

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Itemofarrayemployee68ae5ff5dc68d implements JSONModelInterface
{
    

    
        /** @var string */
        protected $employeePartyId;
    
        /** @var string|null */
        protected $employeeIndividualTaxpayerIdentificationNumber;
    
        /** @var string|null */
        protected $employeeSocialSecurityNumber;
    
        /** @var string|null */
        protected $employeeIdentifier;
    
        /** @var LDExBEM_2020240913_EmployeeName68ae5ff5dca25 */
        protected $employeeName;
    
        /** @var string */
        protected $employeeGenderCode;
    
        /** @var string */
        protected $employeeBirthDate;
    
        /** @var string|null */
        protected $maritalStatusCode;
    
        /** @var string|null */
        protected $employeeTobaccoUseCode;
    
        /** @var string|null */
        protected $employeeHomePhone;
    
        /** @var string|null */
        protected $employeeWorkPhone;
    
        /** @var string|null */
        protected $employeeMobilePhone;
    
        /** @var LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6 */
        protected $employeeMailingAddress;
    
        /** @var LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null */
        protected $employeeHomeAddress;
    
        /** @var LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null */
        protected $employeeWorkAddress;
    
        /** @var string|null */
        protected $employeeEmail;
    
        /** @var string|null */
        protected $employeeAlternateEmail;
    
        /** @var LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e|null */
        protected $employmentInformation;
    
        /** @var LDExBEM_2020240913_ItemofarrayenrollmentInformation68ae5ff5dfec8[]|null */
        protected $enrollmentInformation;
    
        /** @var LDExBEM_2020240913_Itemofarrayevent68ae5ff5e0280[]|null */
        protected $event;
    
        /** @var string[]|null */
        protected $employeeEventId;
    
        /** @var LDExBEM_2020240913_Itemofarraydependent68ae5ff5e090b[]|null */
        protected $dependent;
    
        /** @var LDExBEM_2020240913_ItemofarrayotherParty68ae5ff5e12ec[]|null */
        protected $otherParty;
    
        /** @var LDExBEM_2020240913_ItemofarraybeneficiaryGroup68ae5ff5e1c3b[]|null */
        protected $beneficiaryGroup;
    
        /** @var LDExBEM_2020240913_Itemofarrayproducer68ae5ff5e2233[]|null */
        protected $producer;
    
        /** @var LDExBEM_2020240913_Itemofarraycoverage68ae5ff5e2bd3[]|null */
        protected $coverage;
    
        /** @var LDExBEM_2020240913_ItemofarrayemployeeForm68ae5ff5e6637[]|null */
        protected $employeeForm;
    
        /** @var bool|null */
        protected $disabilityIndicator;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Itemofarrayemployee68ae5ff5dc68d constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processEmployeePartyId($rawModelDataInput);
            
        
            
                $this->processEmployeeIndividualTaxpayerIdentificationNumber($rawModelDataInput);
            
        
            
                $this->processEmployeeSocialSecurityNumber($rawModelDataInput);
            
        
            
                $this->processEmployeeIdentifier($rawModelDataInput);
            
        
            
                $this->processEmployeeName($rawModelDataInput);
            
        
            
                $this->processEmployeeGenderCode($rawModelDataInput);
            
        
            
                $this->processEmployeeBirthDate($rawModelDataInput);
            
        
            
                $this->processMaritalStatusCode($rawModelDataInput);
            
        
            
                $this->processEmployeeTobaccoUseCode($rawModelDataInput);
            
        
            
                $this->processEmployeeHomePhone($rawModelDataInput);
            
        
            
                $this->processEmployeeWorkPhone($rawModelDataInput);
            
        
            
                $this->processEmployeeMobilePhone($rawModelDataInput);
            
        
            
                $this->processEmployeeMailingAddress($rawModelDataInput);
            
        
            
                $this->processEmployeeHomeAddress($rawModelDataInput);
            
        
            
                $this->processEmployeeWorkAddress($rawModelDataInput);
            
        
            
                $this->processEmployeeEmail($rawModelDataInput);
            
        
            
                $this->processEmployeeAlternateEmail($rawModelDataInput);
            
        
            
                $this->processEmploymentInformation($rawModelDataInput);
            
        
            
                $this->processEnrollmentInformation($rawModelDataInput);
            
        
            
                $this->processEvent($rawModelDataInput);
            
        
            
                $this->processEmployeeEventId($rawModelDataInput);
            
        
            
                $this->processDependent($rawModelDataInput);
            
        
            
                $this->processOtherParty($rawModelDataInput);
            
        
            
                $this->processBeneficiaryGroup($rawModelDataInput);
            
        
            
                $this->processProducer($rawModelDataInput);
            
        
            
                $this->processCoverage($rawModelDataInput);
            
        
            
                $this->processEmployeeForm($rawModelDataInput);
            
        
            
                $this->processDisabilityIndicator($rawModelDataInput);
            
        

        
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
             * Get the value of employeePartyID.
             *
             * 
             *
             * @return string
             */
            public function getEmployeePartyId()
                : string
            {
                

                return $this->employeePartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property employeePartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeePartyId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employeePartyID', $modelData) ? $modelData['employeePartyID'] : $this->employeePartyId;

                

                $this->employeePartyId = $this->validateEmployeePartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property employeePartyId
             */
            protected function validateEmployeePartyId($value, array $modelData)
            {
                
                    

if (!array_key_exists('employeePartyID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employeePartyID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeePartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeIndividualTaxpayerIdentificationNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeIndividualTaxpayerIdentificationNumber()
                : ?string
            {
                

                return $this->employeeIndividualTaxpayerIdentificationNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeIndividualTaxpayerIdentificationNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeIndividualTaxpayerIdentificationNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeIndividualTaxpayerIdentificationNumber', $modelData) && $this->employeeIndividualTaxpayerIdentificationNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeIndividualTaxpayerIdentificationNumber', $modelData) ? $modelData['employeeIndividualTaxpayerIdentificationNumber'] : $this->employeeIndividualTaxpayerIdentificationNumber;

                

                $this->employeeIndividualTaxpayerIdentificationNumber = $this->validateEmployeeIndividualTaxpayerIdentificationNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeIndividualTaxpayerIdentificationNumber
             */
            protected function validateEmployeeIndividualTaxpayerIdentificationNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeIndividualTaxpayerIdentificationNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeSocialSecurityNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeSocialSecurityNumber()
                : ?string
            {
                

                return $this->employeeSocialSecurityNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeSocialSecurityNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeSocialSecurityNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeSocialSecurityNumber', $modelData) && $this->employeeSocialSecurityNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeSocialSecurityNumber', $modelData) ? $modelData['employeeSocialSecurityNumber'] : $this->employeeSocialSecurityNumber;

                

                $this->employeeSocialSecurityNumber = $this->validateEmployeeSocialSecurityNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeSocialSecurityNumber
             */
            protected function validateEmployeeSocialSecurityNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeSocialSecurityNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeIdentifier()
                : ?string
            {
                

                return $this->employeeIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeIdentifier', $modelData) && $this->employeeIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeIdentifier', $modelData) ? $modelData['employeeIdentifier'] : $this->employeeIdentifier;

                

                $this->employeeIdentifier = $this->validateEmployeeIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeIdentifier
             */
            protected function validateEmployeeIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeName.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployeeName68ae5ff5dca25
             */
            public function getEmployeeName()
                : LDExBEM_2020240913_EmployeeName68ae5ff5dca25
            {
                

                return $this->employeeName;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employeeName', $modelData) ? $modelData['employeeName'] : $this->employeeName;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployeeName68ae5ff5dca25($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'employeeName',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->employeeName = $this->validateEmployeeName($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeName
             */
            protected function validateEmployeeName($value, array $modelData)
            {
                
                    

if (!array_key_exists('employeeName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employeeName',
)));
}

                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeName',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployeeName68ae5ff5dca25)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'employeeName',
  1 => 'LDExBEM_2020240913_EmployeeName68ae5ff5dca25',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeGenderCode.
             *
             * 
             *
             * @return string
             */
            public function getEmployeeGenderCode()
                : string
            {
                

                return $this->employeeGenderCode;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeGenderCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeGenderCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employeeGenderCode', $modelData) ? $modelData['employeeGenderCode'] : $this->employeeGenderCode;

                

                $this->employeeGenderCode = $this->validateEmployeeGenderCode($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeGenderCode
             */
            protected function validateEmployeeGenderCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('employeeGenderCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employeeGenderCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeGenderCode',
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
  0 => 'employeeGenderCode',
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
             * Get the value of employeeBirthDate.
             *
             * 
             *
             * @return string
             */
            public function getEmployeeBirthDate()
                : string
            {
                

                return $this->employeeBirthDate;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeBirthDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeBirthDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employeeBirthDate', $modelData) ? $modelData['employeeBirthDate'] : $this->employeeBirthDate;

                

                $this->employeeBirthDate = $this->validateEmployeeBirthDate($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeBirthDate
             */
            protected function validateEmployeeBirthDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('employeeBirthDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employeeBirthDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeBirthDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of maritalStatusCode.
             *
             * 
             *
             * @return string|null
             */
            public function getMaritalStatusCode()
                : ?string
            {
                

                return $this->maritalStatusCode;
            }

            

            /**
             * Extract the value, perform validations and set the property maritalStatusCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processMaritalStatusCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('maritalStatusCode', $modelData) && $this->maritalStatusCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('maritalStatusCode', $modelData) ? $modelData['maritalStatusCode'] : $this->maritalStatusCode;

                

                $this->maritalStatusCode = $this->validateMaritalStatusCode($value, $modelData);
            }

            /**
             * Execute all validators for the property maritalStatusCode
             */
            protected function validateMaritalStatusCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'maritalStatusCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Divorced',
   'DomesticPartner',
   'LegallySeparated',
   'Married',
   'Single',
   'Widowed',
   'Unknown',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'maritalStatusCode',
  1 => 
  array (
    0 => 'Divorced',
    1 => 'DomesticPartner',
    2 => 'LegallySeparated',
    3 => 'Married',
    4 => 'Single',
    5 => 'Widowed',
    6 => 'Unknown',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeTobaccoUseCode.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeTobaccoUseCode()
                : ?string
            {
                

                return $this->employeeTobaccoUseCode;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeTobaccoUseCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeTobaccoUseCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeTobaccoUseCode', $modelData) && $this->employeeTobaccoUseCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeTobaccoUseCode', $modelData) ? $modelData['employeeTobaccoUseCode'] : $this->employeeTobaccoUseCode;

                

                $this->employeeTobaccoUseCode = $this->validateEmployeeTobaccoUseCode($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeTobaccoUseCode
             */
            protected function validateEmployeeTobaccoUseCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeTobaccoUseCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'N',
   'Y',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'employeeTobaccoUseCode',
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
             * Get the value of employeeHomePhone.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeHomePhone()
                : ?string
            {
                

                return $this->employeeHomePhone;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeHomePhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeHomePhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeHomePhone', $modelData) && $this->employeeHomePhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeHomePhone', $modelData) ? $modelData['employeeHomePhone'] : $this->employeeHomePhone;

                

                $this->employeeHomePhone = $this->validateEmployeeHomePhone($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeHomePhone
             */
            protected function validateEmployeeHomePhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeHomePhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeWorkPhone.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeWorkPhone()
                : ?string
            {
                

                return $this->employeeWorkPhone;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeWorkPhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeWorkPhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeWorkPhone', $modelData) && $this->employeeWorkPhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeWorkPhone', $modelData) ? $modelData['employeeWorkPhone'] : $this->employeeWorkPhone;

                

                $this->employeeWorkPhone = $this->validateEmployeeWorkPhone($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeWorkPhone
             */
            protected function validateEmployeeWorkPhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeWorkPhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeMobilePhone.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeMobilePhone()
                : ?string
            {
                

                return $this->employeeMobilePhone;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeMobilePhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeMobilePhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeMobilePhone', $modelData) && $this->employeeMobilePhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeMobilePhone', $modelData) ? $modelData['employeeMobilePhone'] : $this->employeeMobilePhone;

                

                $this->employeeMobilePhone = $this->validateEmployeeMobilePhone($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeMobilePhone
             */
            protected function validateEmployeeMobilePhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeMobilePhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeMailingAddress.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
             */
            public function getEmployeeMailingAddress()
                : LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
            {
                

                return $this->employeeMailingAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeMailingAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeMailingAddress(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('employeeMailingAddress', $modelData) ? $modelData['employeeMailingAddress'] : $this->employeeMailingAddress;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'employeeMailingAddress',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->employeeMailingAddress = $this->validateEmployeeMailingAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeMailingAddress
             */
            protected function validateEmployeeMailingAddress($value, array $modelData)
            {
                
                    

if (!array_key_exists('employeeMailingAddress', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'employeeMailingAddress',
)));
}

                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeMailingAddress',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'employeeMailingAddress',
  1 => 'LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeHomeAddress.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null
             */
            public function getEmployeeHomeAddress()
                : ?LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
            {
                

                return $this->employeeHomeAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeHomeAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeHomeAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeHomeAddress', $modelData) && $this->employeeHomeAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeHomeAddress', $modelData) ? $modelData['employeeHomeAddress'] : $this->employeeHomeAddress;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'employeeHomeAddress',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->employeeHomeAddress = $this->validateEmployeeHomeAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeHomeAddress
             */
            protected function validateEmployeeHomeAddress($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeHomeAddress',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'employeeHomeAddress',
  1 => 'LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeWorkAddress.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6|null
             */
            public function getEmployeeWorkAddress()
                : ?LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6
            {
                

                return $this->employeeWorkAddress;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeWorkAddress
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeWorkAddress(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeWorkAddress', $modelData) && $this->employeeWorkAddress === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeWorkAddress', $modelData) ? $modelData['employeeWorkAddress'] : $this->employeeWorkAddress;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'employeeWorkAddress',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->employeeWorkAddress = $this->validateEmployeeWorkAddress($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeWorkAddress
             */
            protected function validateEmployeeWorkAddress($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeWorkAddress',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'employeeWorkAddress',
  1 => 'LDExBEM_2020240913_EmployerAddress68ae5ff5dc1c6',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeEmail.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeEmail()
                : ?string
            {
                

                return $this->employeeEmail;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeEmail
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeEmail(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeEmail', $modelData) && $this->employeeEmail === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeEmail', $modelData) ? $modelData['employeeEmail'] : $this->employeeEmail;

                

                $this->employeeEmail = $this->validateEmployeeEmail($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeEmail
             */
            protected function validateEmployeeEmail($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeEmail',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeAlternateEmail.
             *
             * 
             *
             * @return string|null
             */
            public function getEmployeeAlternateEmail()
                : ?string
            {
                

                return $this->employeeAlternateEmail;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeAlternateEmail
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeAlternateEmail(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeAlternateEmail', $modelData) && $this->employeeAlternateEmail === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeAlternateEmail', $modelData) ? $modelData['employeeAlternateEmail'] : $this->employeeAlternateEmail;

                

                $this->employeeAlternateEmail = $this->validateEmployeeAlternateEmail($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeAlternateEmail
             */
            protected function validateEmployeeAlternateEmail($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeAlternateEmail',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of employmentInformation.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e|null
             */
            public function getEmploymentInformation()
                : ?LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e
            {
                

                return $this->employmentInformation;
            }

            

            /**
             * Extract the value, perform validations and set the property employmentInformation
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmploymentInformation(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employmentInformation', $modelData) && $this->employmentInformation === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employmentInformation', $modelData) ? $modelData['employmentInformation'] : $this->employmentInformation;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'employmentInformation',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->employmentInformation = $this->validateEmploymentInformation($value, $modelData);
            }

            /**
             * Execute all validators for the property employmentInformation
             */
            protected function validateEmploymentInformation($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employmentInformation',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'employmentInformation',
  1 => 'LDExBEM_2020240913_EmploymentInformation68ae5ff5dd73e',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of enrollmentInformation.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayenrollmentInformation68ae5ff5dfec8[]|null
             */
            public function getEnrollmentInformation()
                : ?array
            {
                

                return $this->enrollmentInformation;
            }

            

            /**
             * Extract the value, perform validations and set the property enrollmentInformation
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEnrollmentInformation(array $modelData): void
            {
                
                    
                        if (!array_key_exists('enrollmentInformation', $modelData) && $this->enrollmentInformation === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('enrollmentInformation', $modelData) ? $modelData['enrollmentInformation'] : $this->enrollmentInformation;

                

                $this->enrollmentInformation = $this->validateEnrollmentInformation($value, $modelData);
            }

            /**
             * Execute all validators for the property enrollmentInformation
             */
            protected function validateEnrollmentInformation($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'enrollmentInformation',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'enrollmentInformation',
  1 => 0,
)));
}

                
                    $this->validateEnrollmentInformation_ArrayItem_68ae5ff5e01a4($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of event.
             *
             * 
             *
             * @return LDExBEM_2020240913_Itemofarrayevent68ae5ff5e0280[]|null
             */
            public function getEvent()
                : ?array
            {
                

                return $this->event;
            }

            

            /**
             * Extract the value, perform validations and set the property event
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEvent(array $modelData): void
            {
                
                    
                        if (!array_key_exists('event', $modelData) && $this->event === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('event', $modelData) ? $modelData['event'] : $this->event;

                

                $this->event = $this->validateEvent($value, $modelData);
            }

            /**
             * Execute all validators for the property event
             */
            protected function validateEvent($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'event',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'event',
  1 => 0,
)));
}

                
                    $this->validateEvent_ArrayItem_68ae5ff5e069a($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeEventID.
             *
             * 
             *
             * @return string[]|null
             */
            public function getEmployeeEventId()
                : ?array
            {
                

                return $this->employeeEventId;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeEventId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeEventId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeEventID', $modelData) && $this->employeeEventId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeEventID', $modelData) ? $modelData['employeeEventID'] : $this->employeeEventId;

                

                $this->employeeEventId = $this->validateEmployeeEventId($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeEventId
             */
            protected function validateEmployeeEventId($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeEventID',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'employeeEventID',
  1 => 0,
)));
}

                
                    $this->validateEmployeeEventId_ArrayItem_68ae5ff5e0767($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of dependent.
             *
             * 
             *
             * @return LDExBEM_2020240913_Itemofarraydependent68ae5ff5e090b[]|null
             */
            public function getDependent()
                : ?array
            {
                

                return $this->dependent;
            }

            

            /**
             * Extract the value, perform validations and set the property dependent
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processDependent(array $modelData): void
            {
                
                    
                        if (!array_key_exists('dependent', $modelData) && $this->dependent === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('dependent', $modelData) ? $modelData['dependent'] : $this->dependent;

                

                $this->dependent = $this->validateDependent($value, $modelData);
            }

            /**
             * Execute all validators for the property dependent
             */
            protected function validateDependent($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'dependent',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'dependent',
  1 => 0,
)));
}

                
                    $this->validateDependent_ArrayItem_68ae5ff5e1204($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of otherParty.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayotherParty68ae5ff5e12ec[]|null
             */
            public function getOtherParty()
                : ?array
            {
                

                return $this->otherParty;
            }

            

            /**
             * Extract the value, perform validations and set the property otherParty
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processOtherParty(array $modelData): void
            {
                
                    
                        if (!array_key_exists('otherParty', $modelData) && $this->otherParty === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('otherParty', $modelData) ? $modelData['otherParty'] : $this->otherParty;

                

                $this->otherParty = $this->validateOtherParty($value, $modelData);
            }

            /**
             * Execute all validators for the property otherParty
             */
            protected function validateOtherParty($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'otherParty',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'otherParty',
  1 => 0,
)));
}

                
                    $this->validateOtherParty_ArrayItem_68ae5ff5e1b4f($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of beneficiaryGroup.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarraybeneficiaryGroup68ae5ff5e1c3b[]|null
             */
            public function getBeneficiaryGroup()
                : ?array
            {
                

                return $this->beneficiaryGroup;
            }

            

            /**
             * Extract the value, perform validations and set the property beneficiaryGroup
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBeneficiaryGroup(array $modelData): void
            {
                
                    
                        if (!array_key_exists('beneficiaryGroup', $modelData) && $this->beneficiaryGroup === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('beneficiaryGroup', $modelData) ? $modelData['beneficiaryGroup'] : $this->beneficiaryGroup;

                

                $this->beneficiaryGroup = $this->validateBeneficiaryGroup($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiaryGroup
             */
            protected function validateBeneficiaryGroup($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiaryGroup',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'beneficiaryGroup',
  1 => 0,
)));
}

                
                    $this->validateBeneficiaryGroup_ArrayItem_68ae5ff5e215d($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of producer.
             *
             * 
             *
             * @return LDExBEM_2020240913_Itemofarrayproducer68ae5ff5e2233[]|null
             */
            public function getProducer()
                : ?array
            {
                

                return $this->producer;
            }

            

            /**
             * Extract the value, perform validations and set the property producer
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProducer(array $modelData): void
            {
                
                    
                        if (!array_key_exists('producer', $modelData) && $this->producer === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('producer', $modelData) ? $modelData['producer'] : $this->producer;

                

                $this->producer = $this->validateProducer($value, $modelData);
            }

            /**
             * Execute all validators for the property producer
             */
            protected function validateProducer($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'producer',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'producer',
  1 => 0,
)));
}

                
                    $this->validateProducer_ArrayItem_68ae5ff5e2aec($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverage.
             *
             * 
             *
             * @return LDExBEM_2020240913_Itemofarraycoverage68ae5ff5e2bd3[]|null
             */
            public function getCoverage()
                : ?array
            {
                

                return $this->coverage;
            }

            

            /**
             * Extract the value, perform validations and set the property coverage
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverage(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverage', $modelData) && $this->coverage === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverage', $modelData) ? $modelData['coverage'] : $this->coverage;

                

                $this->coverage = $this->validateCoverage($value, $modelData);
            }

            /**
             * Execute all validators for the property coverage
             */
            protected function validateCoverage($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverage',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'coverage',
  1 => 0,
)));
}

                
                    $this->validateCoverage_ArrayItem_68ae5ff5e6549($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of employeeForm.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayemployeeForm68ae5ff5e6637[]|null
             */
            public function getEmployeeForm()
                : ?array
            {
                

                return $this->employeeForm;
            }

            

            /**
             * Extract the value, perform validations and set the property employeeForm
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processEmployeeForm(array $modelData): void
            {
                
                    
                        if (!array_key_exists('employeeForm', $modelData) && $this->employeeForm === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('employeeForm', $modelData) ? $modelData['employeeForm'] : $this->employeeForm;

                

                $this->employeeForm = $this->validateEmployeeForm($value, $modelData);
            }

            /**
             * Execute all validators for the property employeeForm
             */
            protected function validateEmployeeForm($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'employeeForm',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'employeeForm',
  1 => 0,
)));
}

                
                    $this->validateEmployeeForm_ArrayItem_68ae5ff5e7132($value, $modelData);
                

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
        
    

    private function validateEnrollmentInformation_ArrayItem_68ae5ff5e01a4(&$value, $modelData): void {
                    $invalidItems_5649710cd5e2ccaeaf517e7ee9cc6073 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_5649710cd5e2ccaeaf517e7ee9cc6073, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayenrollmentInformation68ae5ff5dfec8($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array enrollmentInformation',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayenrollmentInformation68ae5ff5dfec8)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array enrollmentInformation',
  1 => 'LDExBEM_2020240913_ItemofarrayenrollmentInformation68ae5ff5dfec8',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_5649710cd5e2ccaeaf517e7ee9cc6073[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_5649710cd5e2ccaeaf517e7ee9cc6073[$index])
                ? $invalidItems_5649710cd5e2ccaeaf517e7ee9cc6073[$index][] = $e
                : $invalidItems_5649710cd5e2ccaeaf517e7ee9cc6073[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_5649710cd5e2ccaeaf517e7ee9cc6073);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'enrollmentInformation',
  1 => $invalidItems_5649710cd5e2ccaeaf517e7ee9cc6073,
)));
                    }
                }

private function validateEvent_ArrayItem_68ae5ff5e069a(&$value, $modelData): void {
                    $invalidItems_60b97055682bb080f5078d908af57466 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_60b97055682bb080f5078d908af57466, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Itemofarrayevent68ae5ff5e0280($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array event',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Itemofarrayevent68ae5ff5e0280)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array event',
  1 => 'LDExBEM_2020240913_Itemofarrayevent68ae5ff5e0280',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_60b97055682bb080f5078d908af57466[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_60b97055682bb080f5078d908af57466[$index])
                ? $invalidItems_60b97055682bb080f5078d908af57466[$index][] = $e
                : $invalidItems_60b97055682bb080f5078d908af57466[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_60b97055682bb080f5078d908af57466);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'event',
  1 => $invalidItems_60b97055682bb080f5078d908af57466,
)));
                    }
                }

private function validateEmployeeEventId_ArrayItem_68ae5ff5e0767(&$value, $modelData): void {
                    $invalidItems_2c87fad582aa9347b4eba73110c2cb4b = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_2c87fad582aa9347b4eba73110c2cb4b, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            

            
                

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array employeeEventID',
  1 => 'string',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_2c87fad582aa9347b4eba73110c2cb4b[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_2c87fad582aa9347b4eba73110c2cb4b[$index])
                ? $invalidItems_2c87fad582aa9347b4eba73110c2cb4b[$index][] = $e
                : $invalidItems_2c87fad582aa9347b4eba73110c2cb4b[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_2c87fad582aa9347b4eba73110c2cb4b);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'employeeEventID',
  1 => $invalidItems_2c87fad582aa9347b4eba73110c2cb4b,
)));
                    }
                }

private function validateDependent_ArrayItem_68ae5ff5e1204(&$value, $modelData): void {
                    $invalidItems_80dbedb48d4c05440b473306aa71f4f5 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_80dbedb48d4c05440b473306aa71f4f5, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Itemofarraydependent68ae5ff5e090b($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array dependent',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Itemofarraydependent68ae5ff5e090b)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array dependent',
  1 => 'LDExBEM_2020240913_Itemofarraydependent68ae5ff5e090b',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_80dbedb48d4c05440b473306aa71f4f5[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_80dbedb48d4c05440b473306aa71f4f5[$index])
                ? $invalidItems_80dbedb48d4c05440b473306aa71f4f5[$index][] = $e
                : $invalidItems_80dbedb48d4c05440b473306aa71f4f5[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_80dbedb48d4c05440b473306aa71f4f5);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'dependent',
  1 => $invalidItems_80dbedb48d4c05440b473306aa71f4f5,
)));
                    }
                }

private function validateOtherParty_ArrayItem_68ae5ff5e1b4f(&$value, $modelData): void {
                    $invalidItems_047108ac8098336b6c7e1eb737dd6cd8 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_047108ac8098336b6c7e1eb737dd6cd8, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayotherParty68ae5ff5e12ec($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array otherParty',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayotherParty68ae5ff5e12ec)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array otherParty',
  1 => 'LDExBEM_2020240913_ItemofarrayotherParty68ae5ff5e12ec',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_047108ac8098336b6c7e1eb737dd6cd8[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_047108ac8098336b6c7e1eb737dd6cd8[$index])
                ? $invalidItems_047108ac8098336b6c7e1eb737dd6cd8[$index][] = $e
                : $invalidItems_047108ac8098336b6c7e1eb737dd6cd8[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_047108ac8098336b6c7e1eb737dd6cd8);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'otherParty',
  1 => $invalidItems_047108ac8098336b6c7e1eb737dd6cd8,
)));
                    }
                }

private function validateBeneficiaryGroup_ArrayItem_68ae5ff5e215d(&$value, $modelData): void {
                    $invalidItems_0e625daab4558df83a670667169bf50e = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_0e625daab4558df83a670667169bf50e, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarraybeneficiaryGroup68ae5ff5e1c3b($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array beneficiaryGroup',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarraybeneficiaryGroup68ae5ff5e1c3b)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array beneficiaryGroup',
  1 => 'LDExBEM_2020240913_ItemofarraybeneficiaryGroup68ae5ff5e1c3b',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_0e625daab4558df83a670667169bf50e[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_0e625daab4558df83a670667169bf50e[$index])
                ? $invalidItems_0e625daab4558df83a670667169bf50e[$index][] = $e
                : $invalidItems_0e625daab4558df83a670667169bf50e[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_0e625daab4558df83a670667169bf50e);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'beneficiaryGroup',
  1 => $invalidItems_0e625daab4558df83a670667169bf50e,
)));
                    }
                }

private function validateProducer_ArrayItem_68ae5ff5e2aec(&$value, $modelData): void {
                    $invalidItems_faaa7ddb1632e64c6948ba6d3f7cfa86 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_faaa7ddb1632e64c6948ba6d3f7cfa86, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Itemofarrayproducer68ae5ff5e2233($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array producer',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Itemofarrayproducer68ae5ff5e2233)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array producer',
  1 => 'LDExBEM_2020240913_Itemofarrayproducer68ae5ff5e2233',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_faaa7ddb1632e64c6948ba6d3f7cfa86[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_faaa7ddb1632e64c6948ba6d3f7cfa86[$index])
                ? $invalidItems_faaa7ddb1632e64c6948ba6d3f7cfa86[$index][] = $e
                : $invalidItems_faaa7ddb1632e64c6948ba6d3f7cfa86[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_faaa7ddb1632e64c6948ba6d3f7cfa86);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'producer',
  1 => $invalidItems_faaa7ddb1632e64c6948ba6d3f7cfa86,
)));
                    }
                }

private function validateCoverage_ArrayItem_68ae5ff5e6549(&$value, $modelData): void {
                    $invalidItems_bd31ff5245b0c48de665cc57e80f5bf6 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_bd31ff5245b0c48de665cc57e80f5bf6, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Itemofarraycoverage68ae5ff5e2bd3($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array coverage',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Itemofarraycoverage68ae5ff5e2bd3)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array coverage',
  1 => 'LDExBEM_2020240913_Itemofarraycoverage68ae5ff5e2bd3',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_bd31ff5245b0c48de665cc57e80f5bf6[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_bd31ff5245b0c48de665cc57e80f5bf6[$index])
                ? $invalidItems_bd31ff5245b0c48de665cc57e80f5bf6[$index][] = $e
                : $invalidItems_bd31ff5245b0c48de665cc57e80f5bf6[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_bd31ff5245b0c48de665cc57e80f5bf6);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'coverage',
  1 => $invalidItems_bd31ff5245b0c48de665cc57e80f5bf6,
)));
                    }
                }

private function validateEmployeeForm_ArrayItem_68ae5ff5e7132(&$value, $modelData): void {
                    $invalidItems_466d7107881d9f500cdc3baab3ef4505 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_466d7107881d9f500cdc3baab3ef4505, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayemployeeForm68ae5ff5e6637($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array employeeForm',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayemployeeForm68ae5ff5e6637)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array employeeForm',
  1 => 'LDExBEM_2020240913_ItemofarrayemployeeForm68ae5ff5e6637',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_466d7107881d9f500cdc3baab3ef4505[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_466d7107881d9f500cdc3baab3ef4505[$index])
                ? $invalidItems_466d7107881d9f500cdc3baab3ef4505[$index][] = $e
                : $invalidItems_466d7107881d9f500cdc3baab3ef4505[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_466d7107881d9f500cdc3baab3ef4505);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'employeeForm',
  1 => $invalidItems_466d7107881d9f500cdc3baab3ef4505,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
