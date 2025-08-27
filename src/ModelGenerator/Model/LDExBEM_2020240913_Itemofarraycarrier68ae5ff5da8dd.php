<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Itemofarraycarrier68ae5ff5da8dd

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Itemofarraycarrier68ae5ff5da8dd implements JSONModelInterface
{
    

    
        /** @var string */
        protected $carrierId;
    
        /** @var string */
        protected $carrierName;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Itemofarraycarrier68ae5ff5da8dd constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processCarrierId($rawModelDataInput);
            
        
            
                $this->processCarrierName($rawModelDataInput);
            
        

        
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
             * Get the value of carrierID.
             *
             * 
             *
             * @return string
             */
            public function getCarrierId()
                : string
            {
                

                return $this->carrierId;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('carrierID', $modelData) ? $modelData['carrierID'] : $this->carrierId;

                

                $this->carrierId = $this->validateCarrierId($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierId
             */
            protected function validateCarrierId($value, array $modelData)
            {
                
                    

if (!array_key_exists('carrierID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'carrierID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of carrierName.
             *
             * 
             *
             * @return string
             */
            public function getCarrierName()
                : string
            {
                

                return $this->carrierName;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('carrierName', $modelData) ? $modelData['carrierName'] : $this->carrierName;

                

                $this->carrierName = $this->validateCarrierName($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierName
             */
            protected function validateCarrierName($value, array $modelData)
            {
                
                    

if (!array_key_exists('carrierName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'carrierName',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
