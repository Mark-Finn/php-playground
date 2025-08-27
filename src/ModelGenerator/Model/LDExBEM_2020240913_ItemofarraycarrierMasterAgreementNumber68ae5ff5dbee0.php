<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarraycarrierMasterAgreementNumber68ae5ff5dbee0

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarraycarrierMasterAgreementNumber68ae5ff5dbee0 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $carrierMasterAgreementNumberId;
    
        /** @var string */
        protected $masterAgreementNumber;
    
        /** @var string */
        protected $carrierId;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarraycarrierMasterAgreementNumber68ae5ff5dbee0 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processCarrierMasterAgreementNumberId($rawModelDataInput);
            
        
            
                $this->processMasterAgreementNumber($rawModelDataInput);
            
        
            
                $this->processCarrierId($rawModelDataInput);
            
        

        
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
             * Get the value of carrierMasterAgreementNumberID.
             *
             * 
             *
             * @return string
             */
            public function getCarrierMasterAgreementNumberId()
                : string
            {
                

                return $this->carrierMasterAgreementNumberId;
            }

            

            /**
             * Extract the value, perform validations and set the property carrierMasterAgreementNumberId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCarrierMasterAgreementNumberId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('carrierMasterAgreementNumberID', $modelData) ? $modelData['carrierMasterAgreementNumberID'] : $this->carrierMasterAgreementNumberId;

                

                $this->carrierMasterAgreementNumberId = $this->validateCarrierMasterAgreementNumberId($value, $modelData);
            }

            /**
             * Execute all validators for the property carrierMasterAgreementNumberId
             */
            protected function validateCarrierMasterAgreementNumberId($value, array $modelData)
            {
                
                    

if (!array_key_exists('carrierMasterAgreementNumberID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'carrierMasterAgreementNumberID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'carrierMasterAgreementNumberID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of masterAgreementNumber.
             *
             * 
             *
             * @return string
             */
            public function getMasterAgreementNumber()
                : string
            {
                

                return $this->masterAgreementNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property masterAgreementNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processMasterAgreementNumber(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('masterAgreementNumber', $modelData) ? $modelData['masterAgreementNumber'] : $this->masterAgreementNumber;

                

                $this->masterAgreementNumber = $this->validateMasterAgreementNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property masterAgreementNumber
             */
            protected function validateMasterAgreementNumber($value, array $modelData)
            {
                
                    

if (!array_key_exists('masterAgreementNumber', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'masterAgreementNumber',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'masterAgreementNumber',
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
        
    

    
}

// @codeCoverageIgnoreEnd
