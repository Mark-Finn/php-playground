<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913

 *
 * 2.0.2024.09.13
 *
 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913 implements JSONModelInterface
{
    

    
        /** @var LDExBEM_2020240913_Transmission68ae5ff5d8f1a|null */
        protected $transmission;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processTransmission($rawModelDataInput);
            
        

        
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
             * Get the value of transmission.
             *
             * 
             *
             * @return LDExBEM_2020240913_Transmission68ae5ff5d8f1a|null
             */
            public function getTransmission()
                : ?LDExBEM_2020240913_Transmission68ae5ff5d8f1a
            {
                

                return $this->transmission;
            }

            

            /**
             * Extract the value, perform validations and set the property transmission
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTransmission(array $modelData): void
            {
                
                    
                        if (!array_key_exists('transmission', $modelData) && $this->transmission === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('transmission', $modelData) ? $modelData['transmission'] : $this->transmission;

                $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_Transmission68ae5ff5d8f1a($value) : $value;
    } catch (\Exception $instantiationException) {
        
            $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\NestedObjectException($value ?? null, ...array (
  0 => 'transmission',
  1 => $instantiationException,
)));
        

        
            return $instantiationException;
        
    }
})($value)
;

                $this->transmission = $this->validateTransmission($value, $modelData);
            }

            /**
             * Execute all validators for the property transmission
             */
            protected function validateTransmission($value, array $modelData)
            {
                
                    

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'transmission',
  1 => 'object',
)));
}

                
                    

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_Transmission68ae5ff5d8f1a)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'transmission',
  1 => 'LDExBEM_2020240913_Transmission68ae5ff5d8f1a',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
