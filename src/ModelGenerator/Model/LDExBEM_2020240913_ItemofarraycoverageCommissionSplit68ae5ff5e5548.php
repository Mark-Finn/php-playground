<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarraycoverageCommissionSplit68ae5ff5e5548

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarraycoverageCommissionSplit68ae5ff5e5548 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $carrierProducerNumberId;
    
        /** @var float */
        protected $compensationSplitPercent;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarraycoverageCommissionSplit68ae5ff5e5548 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processCarrierProducerNumberId($rawModelDataInput);
            
        
            
                $this->processCompensationSplitPercent($rawModelDataInput);
            
        

        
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
             * Get the value of compensationSplitPercent.
             *
             * 
             *
             * @return float
             */
            public function getCompensationSplitPercent()
                : float
            {
                

                return $this->compensationSplitPercent;
            }

            

            /**
             * Extract the value, perform validations and set the property compensationSplitPercent
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCompensationSplitPercent(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('compensationSplitPercent', $modelData) ? $modelData['compensationSplitPercent'] : $this->compensationSplitPercent;

                $value = is_int($value) ? (float) $value : $value;

                $this->compensationSplitPercent = $this->validateCompensationSplitPercent($value, $modelData);
            }

            /**
             * Execute all validators for the property compensationSplitPercent
             */
            protected function validateCompensationSplitPercent($value, array $modelData)
            {
                
                    

if (!array_key_exists('compensationSplitPercent', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'compensationSplitPercent',
)));
}

                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'compensationSplitPercent',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
