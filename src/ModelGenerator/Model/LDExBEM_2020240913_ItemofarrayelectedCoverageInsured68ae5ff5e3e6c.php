<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c implements JSONModelInterface
{
    

    
        /** @var string */
        protected $insuredPartyId;
    
        /** @var bool */
        protected $primaryInsuredIndicator;
    
        /** @var bool|null */
        protected $tobaccoUseIndicator;
    
        /** @var string */
        protected $insuredCoverageEffectiveDate;
    
        /** @var string|null */
        protected $insuredCoverageTerminationDate;
    
        /** @var LDExBEM_2020240913_Provider68ae5ff5e412b|null */
        protected $provider;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayelectedCoverageInsured68ae5ff5e3e6c constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processInsuredPartyId($rawModelDataInput);
            
        
            
                $this->processPrimaryInsuredIndicator($rawModelDataInput);
            
        
            
                $this->processTobaccoUseIndicator($rawModelDataInput);
            
        
            
                $this->processInsuredCoverageEffectiveDate($rawModelDataInput);
            
        
            
                $this->processInsuredCoverageTerminationDate($rawModelDataInput);
            
        
            
                $this->processProvider($rawModelDataInput);
            
        

        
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
             * Get the value of insuredPartyID.
             *
             * 
             *
             * @return string
             */
            public function getInsuredPartyId()
                : string
            {
                

                return $this->insuredPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property insuredPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processInsuredPartyId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('insuredPartyID', $modelData) ? $modelData['insuredPartyID'] : $this->insuredPartyId;

                

                $this->insuredPartyId = $this->validateInsuredPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property insuredPartyId
             */
            protected function validateInsuredPartyId($value, array $modelData)
            {
                
                    

if (!array_key_exists('insuredPartyID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'insuredPartyID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'insuredPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of primaryInsuredIndicator.
             *
             * 
             *
             * @return bool
             */
            public function getPrimaryInsuredIndicator()
                : bool
            {
                

                return $this->primaryInsuredIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property primaryInsuredIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPrimaryInsuredIndicator(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('primaryInsuredIndicator', $modelData) ? $modelData['primaryInsuredIndicator'] : $this->primaryInsuredIndicator;

                

                $this->primaryInsuredIndicator = $this->validatePrimaryInsuredIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property primaryInsuredIndicator
             */
            protected function validatePrimaryInsuredIndicator($value, array $modelData)
            {
                
                    

if (!array_key_exists('primaryInsuredIndicator', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'primaryInsuredIndicator',
)));
}

                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'primaryInsuredIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of tobaccoUseIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getTobaccoUseIndicator()
                : ?bool
            {
                

                return $this->tobaccoUseIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property tobaccoUseIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTobaccoUseIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('tobaccoUseIndicator', $modelData) && $this->tobaccoUseIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('tobaccoUseIndicator', $modelData) ? $modelData['tobaccoUseIndicator'] : $this->tobaccoUseIndicator;

                

                $this->tobaccoUseIndicator = $this->validateTobaccoUseIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property tobaccoUseIndicator
             */
            protected function validateTobaccoUseIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'tobaccoUseIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of insuredCoverageEffectiveDate.
             *
             * 
             *
             * @return string
             */
            public function getInsuredCoverageEffectiveDate()
                : string
            {
                

                return $this->insuredCoverageEffectiveDate;
            }

            

            /**
             * Extract the value, perform validations and set the property insuredCoverageEffectiveDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processInsuredCoverageEffectiveDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('insuredCoverageEffectiveDate', $modelData) ? $modelData['insuredCoverageEffectiveDate'] : $this->insuredCoverageEffectiveDate;

                

                $this->insuredCoverageEffectiveDate = $this->validateInsuredCoverageEffectiveDate($value, $modelData);
            }

            /**
             * Execute all validators for the property insuredCoverageEffectiveDate
             */
            protected function validateInsuredCoverageEffectiveDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('insuredCoverageEffectiveDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'insuredCoverageEffectiveDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'insuredCoverageEffectiveDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of insuredCoverageTerminationDate.
             *
             * 
             *
             * @return string|null
             */
            public function getInsuredCoverageTerminationDate()
                : ?string
            {
                

                return $this->insuredCoverageTerminationDate;
            }

            

            /**
             * Extract the value, perform validations and set the property insuredCoverageTerminationDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processInsuredCoverageTerminationDate(array $modelData): void
            {
                
                    
                        if (!array_key_exists('insuredCoverageTerminationDate', $modelData) && $this->insuredCoverageTerminationDate === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('insuredCoverageTerminationDate', $modelData) ? $modelData['insuredCoverageTerminationDate'] : $this->insuredCoverageTerminationDate;

                

                $this->insuredCoverageTerminationDate = $this->validateInsuredCoverageTerminationDate($value, $modelData);
            }

            /**
             * Execute all validators for the property insuredCoverageTerminationDate
             */
            protected function validateInsuredCoverageTerminationDate($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'insuredCoverageTerminationDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of provider.
             *
             * 
             *
             * @return LDExBEM_2020240913_Provider68ae5ff5e412b|null
             */
            public function getProvider()
                : ?LDExBEM_2020240913_Provider68ae5ff5e412b
            {
                

                return $this->provider;
            }

            

            /**
             * Extract the value, perform validations and set the property provider
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processProvider(array $modelData): void
            {
                
                    
                        if (!array_key_exists('provider', $modelData) && $this->provider === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('provider', $modelData) ? $modelData['provider'] : $this->provider;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Provider68ae5ff5e412b($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'provider',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->provider = $this->validateProvider($value, $modelData);
            }

            /**
             * Execute all validators for the property provider
             */
            protected function validateProvider($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'provider',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Provider68ae5ff5e412b)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'provider',
  1 => 'LDExBEM_2020240913_Provider68ae5ff5e412b',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
