<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_EmployeeName68ae5ff5dca25

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_EmployeeName68ae5ff5dca25 implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $prefixCode;
    
        /** @var string|null */
        protected $firstName;
    
        /** @var string|null */
        protected $middleName;
    
        /** @var string|null */
        protected $lastName;
    
        /** @var string|null */
        protected $suffixCode;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_EmployeeName68ae5ff5dca25 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processPrefixCode($rawModelDataInput);
            
        
            
                $this->processFirstName($rawModelDataInput);
            
        
            
                $this->processMiddleName($rawModelDataInput);
            
        
            
                $this->processLastName($rawModelDataInput);
            
        
            
                $this->processSuffixCode($rawModelDataInput);
            
        

        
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
             * Get the value of prefixCode.
             *
             * 
             *
             * @return string|null
             */
            public function getPrefixCode()
                : ?string
            {
                

                return $this->prefixCode;
            }

            

            /**
             * Extract the value, perform validations and set the property prefixCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPrefixCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('prefixCode', $modelData) && $this->prefixCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('prefixCode', $modelData) ? $modelData['prefixCode'] : $this->prefixCode;

                

                $this->prefixCode = $this->validatePrefixCode($value, $modelData);
            }

            /**
             * Execute all validators for the property prefixCode
             */
            protected function validatePrefixCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'prefixCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Dr',
   'Mr',
   'Mrs',
   'Ms',
   'Rev',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'prefixCode',
  1 => 
  array (
    0 => 'Dr',
    1 => 'Mr',
    2 => 'Mrs',
    3 => 'Ms',
    4 => 'Rev',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of firstName.
             *
             * 
             *
             * @return string|null
             */
            public function getFirstName()
                : ?string
            {
                

                return $this->firstName;
            }

            

            /**
             * Extract the value, perform validations and set the property firstName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFirstName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('firstName', $modelData) && $this->firstName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('firstName', $modelData) ? $modelData['firstName'] : $this->firstName;

                

                $this->firstName = $this->validateFirstName($value, $modelData);
            }

            /**
             * Execute all validators for the property firstName
             */
            protected function validateFirstName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'firstName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of middleName.
             *
             * 
             *
             * @return string|null
             */
            public function getMiddleName()
                : ?string
            {
                

                return $this->middleName;
            }

            

            /**
             * Extract the value, perform validations and set the property middleName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processMiddleName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('middleName', $modelData) && $this->middleName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('middleName', $modelData) ? $modelData['middleName'] : $this->middleName;

                

                $this->middleName = $this->validateMiddleName($value, $modelData);
            }

            /**
             * Execute all validators for the property middleName
             */
            protected function validateMiddleName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'middleName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of lastName.
             *
             * 
             *
             * @return string|null
             */
            public function getLastName()
                : ?string
            {
                

                return $this->lastName;
            }

            

            /**
             * Extract the value, perform validations and set the property lastName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processLastName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('lastName', $modelData) && $this->lastName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('lastName', $modelData) ? $modelData['lastName'] : $this->lastName;

                

                $this->lastName = $this->validateLastName($value, $modelData);
            }

            /**
             * Execute all validators for the property lastName
             */
            protected function validateLastName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'lastName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of suffixCode.
             *
             * 
             *
             * @return string|null
             */
            public function getSuffixCode()
                : ?string
            {
                

                return $this->suffixCode;
            }

            

            /**
             * Extract the value, perform validations and set the property suffixCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSuffixCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('suffixCode', $modelData) && $this->suffixCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('suffixCode', $modelData) ? $modelData['suffixCode'] : $this->suffixCode;

                

                $this->suffixCode = $this->validateSuffixCode($value, $modelData);
            }

            /**
             * Execute all validators for the property suffixCode
             */
            protected function validateSuffixCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'suffixCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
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
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'suffixCode',
  1 => 
  array (
    0 => 'Jr',
    1 => 'Sr',
    2 => 'II',
    3 => 'III',
    4 => 'IV',
    5 => 'V',
    6 => 'VI',
    7 => 'MD',
    8 => 'DDS',
    9 => 'PHD',
    10 => 'Other',
  ),
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
