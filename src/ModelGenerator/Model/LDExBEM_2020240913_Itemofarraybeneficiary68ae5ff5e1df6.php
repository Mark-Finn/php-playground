<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_Itemofarraybeneficiary68ae5ff5e1df6

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_Itemofarraybeneficiary68ae5ff5e1df6 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $beneficiaryPartyId;
    
        /** @var string */
        protected $beneficiaryPartyTypeCode;
    
        /** @var float */
        protected $beneficiaryPercent;
    
        /** @var string */
        protected $beneficiaryTypeCode;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_Itemofarraybeneficiary68ae5ff5e1df6 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processBeneficiaryPartyId($rawModelDataInput);
            
        
            
                $this->processBeneficiaryPartyTypeCode($rawModelDataInput);
            
        
            
                $this->processBeneficiaryPercent($rawModelDataInput);
            
        
            
                $this->processBeneficiaryTypeCode($rawModelDataInput);
            
        

        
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
             * Get the value of beneficiaryPartyID.
             *
             * 
             *
             * @return string
             */
            public function getBeneficiaryPartyId()
                : string
            {
                

                return $this->beneficiaryPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property beneficiaryPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBeneficiaryPartyId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('beneficiaryPartyID', $modelData) ? $modelData['beneficiaryPartyID'] : $this->beneficiaryPartyId;

                

                $this->beneficiaryPartyId = $this->validateBeneficiaryPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiaryPartyId
             */
            protected function validateBeneficiaryPartyId($value, array $modelData)
            {
                
                    

if (!array_key_exists('beneficiaryPartyID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'beneficiaryPartyID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiaryPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of beneficiaryPartyTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getBeneficiaryPartyTypeCode()
                : string
            {
                

                return $this->beneficiaryPartyTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property beneficiaryPartyTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBeneficiaryPartyTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('beneficiaryPartyTypeCode', $modelData) ? $modelData['beneficiaryPartyTypeCode'] : $this->beneficiaryPartyTypeCode;

                

                $this->beneficiaryPartyTypeCode = $this->validateBeneficiaryPartyTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiaryPartyTypeCode
             */
            protected function validateBeneficiaryPartyTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('beneficiaryPartyTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'beneficiaryPartyTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiaryPartyTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Dependent',
   'Employee',
   'OtherParty',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'beneficiaryPartyTypeCode',
  1 => 
  array (
    0 => 'Dependent',
    1 => 'Employee',
    2 => 'OtherParty',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of beneficiaryPercent.
             *
             * 
             *
             * @return float
             */
            public function getBeneficiaryPercent()
                : float
            {
                

                return $this->beneficiaryPercent;
            }

            

            /**
             * Extract the value, perform validations and set the property beneficiaryPercent
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBeneficiaryPercent(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('beneficiaryPercent', $modelData) ? $modelData['beneficiaryPercent'] : $this->beneficiaryPercent;

                $value = is_int($value) ? (float) $value : $value;

                $this->beneficiaryPercent = $this->validateBeneficiaryPercent($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiaryPercent
             */
            protected function validateBeneficiaryPercent($value, array $modelData)
            {
                
                    

if (!array_key_exists('beneficiaryPercent', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'beneficiaryPercent',
)));
}

                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiaryPercent',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of beneficiaryTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getBeneficiaryTypeCode()
                : string
            {
                

                return $this->beneficiaryTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property beneficiaryTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processBeneficiaryTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('beneficiaryTypeCode', $modelData) ? $modelData['beneficiaryTypeCode'] : $this->beneficiaryTypeCode;

                

                $this->beneficiaryTypeCode = $this->validateBeneficiaryTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property beneficiaryTypeCode
             */
            protected function validateBeneficiaryTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('beneficiaryTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'beneficiaryTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'beneficiaryTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Primary',
   'Secondary',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'beneficiaryTypeCode',
  1 => 
  array (
    0 => 'Primary',
    1 => 'Secondary',
  ),
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
