<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayemploymentInformationUserDefinedCategory68ae5ff5ded84

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayemploymentInformationUserDefinedCategory68ae5ff5ded84 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $categoryName;
    
        /** @var string|null */
        protected $categoryValueString;
    
        /** @var string|null */
        protected $categoryTypeCode;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayemploymentInformationUserDefinedCategory68ae5ff5ded84 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processCategoryName($rawModelDataInput);
            
        
            
                $this->processCategoryValueString($rawModelDataInput);
            
        
            
                $this->processCategoryTypeCode($rawModelDataInput);
            
        

        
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
             * Get the value of categoryName.
             *
             * 
             *
             * @return string
             */
            public function getCategoryName()
                : string
            {
                

                return $this->categoryName;
            }

            

            /**
             * Extract the value, perform validations and set the property categoryName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCategoryName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('categoryName', $modelData) ? $modelData['categoryName'] : $this->categoryName;

                

                $this->categoryName = $this->validateCategoryName($value, $modelData);
            }

            /**
             * Execute all validators for the property categoryName
             */
            protected function validateCategoryName($value, array $modelData)
            {
                
                    

if (!array_key_exists('categoryName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'categoryName',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'categoryName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of categoryValueString.
             *
             * 
             *
             * @return string|null
             */
            public function getCategoryValueString()
                : ?string
            {
                

                return $this->categoryValueString;
            }

            

            /**
             * Extract the value, perform validations and set the property categoryValueString
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCategoryValueString(array $modelData): void
            {
                
                    
                        if (!array_key_exists('categoryValueString', $modelData) && $this->categoryValueString === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('categoryValueString', $modelData) ? $modelData['categoryValueString'] : $this->categoryValueString;

                

                $this->categoryValueString = $this->validateCategoryValueString($value, $modelData);
            }

            /**
             * Execute all validators for the property categoryValueString
             */
            protected function validateCategoryValueString($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'categoryValueString',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of categoryTypeCode.
             *
             * 
             *
             * @return string|null
             */
            public function getCategoryTypeCode()
                : ?string
            {
                

                return $this->categoryTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property categoryTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCategoryTypeCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('categoryTypeCode', $modelData) && $this->categoryTypeCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('categoryTypeCode', $modelData) ? $modelData['categoryTypeCode'] : $this->categoryTypeCode;

                

                $this->categoryTypeCode = $this->validateCategoryTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property categoryTypeCode
             */
            protected function validateCategoryTypeCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'categoryTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'GroupStructure',
   'Reporting',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'categoryTypeCode',
  1 => 
  array (
    0 => 'GroupStructure',
    1 => 'Reporting',
  ),
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
