<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Provider68ae5ff5e412b

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Provider68ae5ff5e412b implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $providerIdentificationNumberText;
    
        /** @var string|null */
        protected $providerName;
    
        /** @var bool|null */
        protected $existingPatientIndicator;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Provider68ae5ff5e412b constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processProviderIdentificationNumberText($rawModelDataInput);
            
        
            
                $this->processProviderName($rawModelDataInput);
            
        
            
                $this->processExistingPatientIndicator($rawModelDataInput);
            
        

        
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
             * Get the value of providerIdentificationNumberText.
             *
             * 
             *
             * @return string|null
             */
            public function getProviderIdentificationNumberText()
                : ?string
            {
                

                return $this->providerIdentificationNumberText;
            }

            

            /**
             * Extract the value, perform validations and set the property providerIdentificationNumberText
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProviderIdentificationNumberText(array $modelData): void
            {
                
                    
                        if (!array_key_exists('providerIdentificationNumberText', $modelData) && $this->providerIdentificationNumberText === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('providerIdentificationNumberText', $modelData) ? $modelData['providerIdentificationNumberText'] : $this->providerIdentificationNumberText;

                

                $this->providerIdentificationNumberText = $this->validateProviderIdentificationNumberText($value, $modelData);
            }

            /**
             * Execute all validators for the property providerIdentificationNumberText
             */
            protected function validateProviderIdentificationNumberText($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'providerIdentificationNumberText',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of providerName.
             *
             * 
             *
             * @return string|null
             */
            public function getProviderName()
                : ?string
            {
                

                return $this->providerName;
            }

            

            /**
             * Extract the value, perform validations and set the property providerName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProviderName(array $modelData): void
            {
                
                    
                        if (!array_key_exists('providerName', $modelData) && $this->providerName === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('providerName', $modelData) ? $modelData['providerName'] : $this->providerName;

                

                $this->providerName = $this->validateProviderName($value, $modelData);
            }

            /**
             * Execute all validators for the property providerName
             */
            protected function validateProviderName($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'providerName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of existingPatientIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getExistingPatientIndicator()
                : ?bool
            {
                

                return $this->existingPatientIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property existingPatientIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processExistingPatientIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('existingPatientIndicator', $modelData) && $this->existingPatientIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('existingPatientIndicator', $modelData) ? $modelData['existingPatientIndicator'] : $this->existingPatientIndicator;

                

                $this->existingPatientIndicator = $this->validateExistingPatientIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property existingPatientIndicator
             */
            protected function validateExistingPatientIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'existingPatientIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
