<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayemploymentContact68ae5ff5df176

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayemploymentContact68ae5ff5df176 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $contactTypeCode;
    
        /** @var LDExBEM_2020240913_EmployeeName68ae5ff5dca25 */
        protected $contactName;
    
        /** @var string|null */
        protected $contactSocialSecurityNumber;
    
        /** @var string|null */
        protected $contactIdentifier;
    
        /** @var string|null */
        protected $contactEmail;
    
        /** @var string|null */
        protected $contactOrganizationName;
    
        /** @var string|null */
        protected $contactPhone;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayemploymentContact68ae5ff5df176 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processContactTypeCode($rawModelDataInput);
            
        
            
                $this->processContactName($rawModelDataInput);
            
        
            
                $this->processContactSocialSecurityNumber($rawModelDataInput);
            
        
            
                $this->processContactIdentifier($rawModelDataInput);
            
        
            
                $this->processContactEmail($rawModelDataInput);
            
        
            
                $this->processContactOrganizationName($rawModelDataInput);
            
        
            
                $this->processContactPhone($rawModelDataInput);
            
        

        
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
             * Get the value of contactTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getContactTypeCode()
                : string
            {
                

                return $this->contactTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property contactTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContactTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('contactTypeCode', $modelData) ? $modelData['contactTypeCode'] : $this->contactTypeCode;

                

                $this->contactTypeCode = $this->validateContactTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property contactTypeCode
             */
            protected function validateContactTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('contactTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'contactTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contactTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'AdditionalReportingContact',
   'BenefitsCoordinator',
   'ReportingManager',
   'UnionContact',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'contactTypeCode',
  1 => 
  array (
    0 => 'AdditionalReportingContact',
    1 => 'BenefitsCoordinator',
    2 => 'ReportingManager',
    3 => 'UnionContact',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of contactName.
             *
             * 
             *
             * @return LDExBEM_2020240913_EmployeeName68ae5ff5dca25
             */
            public function getContactName()
                : LDExBEM_2020240913_EmployeeName68ae5ff5dca25
            {
                

                return $this->contactName;
            }

            

            /**
             * Extract the value, perform validations and set the property contactName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContactName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('contactName', $modelData) ? $modelData['contactName'] : $this->contactName;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_EmployeeName68ae5ff5dca25($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'contactName',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->contactName = $this->validateContactName($value, $modelData);
            }

            /**
             * Execute all validators for the property contactName
             */
            protected function validateContactName($value, array $modelData)
            {
                
                    

if (!array_key_exists('contactName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'contactName',
)));
}

                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contactName',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_EmployeeName68ae5ff5dca25)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'contactName',
  1 => 'LDExBEM_2020240913_EmployeeName68ae5ff5dca25',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of contactSocialSecurityNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getContactSocialSecurityNumber()
                : ?string
            {
                

                return $this->contactSocialSecurityNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property contactSocialSecurityNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContactSocialSecurityNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('contactSocialSecurityNumber', $modelData) && $this->contactSocialSecurityNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('contactSocialSecurityNumber', $modelData) ? $modelData['contactSocialSecurityNumber'] : $this->contactSocialSecurityNumber;

                

                $this->contactSocialSecurityNumber = $this->validateContactSocialSecurityNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property contactSocialSecurityNumber
             */
            protected function validateContactSocialSecurityNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contactSocialSecurityNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of contactIdentifier.
             *
             * 
             *
             * @return string|null
             */
            public function getContactIdentifier()
                : ?string
            {
                

                return $this->contactIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property contactIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContactIdentifier(array $modelData): void
            {
                
                    
                        if (!array_key_exists('contactIdentifier', $modelData) && $this->contactIdentifier === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('contactIdentifier', $modelData) ? $modelData['contactIdentifier'] : $this->contactIdentifier;

                

                $this->contactIdentifier = $this->validateContactIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property contactIdentifier
             */
            protected function validateContactIdentifier($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contactIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of contactEmail.
             *
             * 
             *
             * @return string|null
             */
            public function getContactEmail()
                : ?string
            {
                

                return $this->contactEmail;
            }

            

            /**
             * Extract the value, perform validations and set the property contactEmail
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContactEmail(array $modelData): void
            {
                
                    
                        if (!array_key_exists('contactEmail', $modelData) && $this->contactEmail === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('contactEmail', $modelData) ? $modelData['contactEmail'] : $this->contactEmail;

                

                $this->contactEmail = $this->validateContactEmail($value, $modelData);
            }

            /**
             * Execute all validators for the property contactEmail
             */
            protected function validateContactEmail($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contactEmail',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of contactOrganizationName.
             *
             * 
             *
             * @return string|null
             */
            public function getContactOrganizationName()
                : ?string
            {
                

                return $this->contactOrganizationName;
            }

            

            /**
             * Extract the value, perform validations and set the property contactOrganizationName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContactOrganizationName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('contactOrganizationName', $modelData) && $this->contactOrganizationName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('contactOrganizationName', $modelData) ? $modelData['contactOrganizationName'] : $this->contactOrganizationName;

                

                $this->contactOrganizationName = $this->validateContactOrganizationName($value, $modelData);
            }

            /**
             * Execute all validators for the property contactOrganizationName
             */
            protected function validateContactOrganizationName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contactOrganizationName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of contactPhone.
             *
             * 
             *
             * @return string|null
             */
            public function getContactPhone()
                : ?string
            {
                

                return $this->contactPhone;
            }

            

            /**
             * Extract the value, perform validations and set the property contactPhone
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processContactPhone(array $modelData): void
            {
                
                    
                        if (!array_key_exists('contactPhone', $modelData) && $this->contactPhone === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('contactPhone', $modelData) ? $modelData['contactPhone'] : $this->contactPhone;

                

                $this->contactPhone = $this->validateContactPhone($value, $modelData);
            }

            /**
             * Execute all validators for the property contactPhone
             */
            protected function validateContactPhone($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'contactPhone',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
