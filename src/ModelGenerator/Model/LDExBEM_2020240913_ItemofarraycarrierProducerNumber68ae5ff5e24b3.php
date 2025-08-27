<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarraycarrierProducerNumber68ae5ff5e24b3

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarraycarrierProducerNumber68ae5ff5e24b3 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $carrierProducerNumberId;
    
        /** @var string */
        protected $carrierId;
    
        /** @var string */
        protected $carrierProducerNumber;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarraycarrierProducerNumber68ae5ff5e24b3 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processCarrierProducerNumberId($rawModelDataInput);
            
        
            
                $this->processCarrierId($rawModelDataInput);
            
        
            
                $this->processCarrierProducerNumber($rawModelDataInput);
            
        

        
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
             * Get the value of carrierProducerNumberID.
             *
             * 
             *
             * @return string
             */
            public function getCarrierProducerNumberId()
                : string
            {
                

                return $this->carrierProducerNumberId;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierProducerNumberId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierProducerNumberId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('carrierProducerNumberID', $modelData) ? $modelData['carrierProducerNumberID'] : $this->carrierProducerNumberId;

                

                $this->carrierProducerNumberId = $this->validateCarrierProducerNumberId($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierProducerNumberId
             */
            protected function validateCarrierProducerNumberId($value, array $modelData)
            {
                
                    

if (!array_key_exists('carrierProducerNumberID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'carrierProducerNumberID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierProducerNumberID',
  1 => 'string',
)));
}

                

                return $value;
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
             * Get the value of carrierProducerNumber.
             *
             * 
             *
             * @return string
             */
            public function getCarrierProducerNumber()
                : string
            {
                

                return $this->carrierProducerNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierProducerNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierProducerNumber(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('carrierProducerNumber', $modelData) ? $modelData['carrierProducerNumber'] : $this->carrierProducerNumber;

                

                $this->carrierProducerNumber = $this->validateCarrierProducerNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierProducerNumber
             */
            protected function validateCarrierProducerNumber($value, array $modelData)
            {
                
                    

if (!array_key_exists('carrierProducerNumber', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'carrierProducerNumber',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierProducerNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
