<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayemployeeForm68ae5ff5e6637

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayemployeeForm68ae5ff5e6637 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $formId;
    
        /** @var string */
        protected $formName;
    
        /** @var string|null */
        protected $formNumber;
    
        /** @var string */
        protected $formCreationDate;
    
        /** @var string */
        protected $formCompletionDate;
    
        /** @var string */
        protected $formTypeCode;
    
        /** @var string */
        protected $formDataTypeCode;
    
        /** @var int[]|null */
        protected $formData;
    
        /** @var string|null */
        protected $formDataGuid;
    
        /** @var LDExBEM_2020240913_ItemofarrayformSignature68ae5ff5e6bd4[]|null */
        protected $formSignature;
    
        /** @var string[] */
        protected $formCoverageId;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayemployeeForm68ae5ff5e6637 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processFormId($rawModelDataInput);
            
        
            
                $this->processFormName($rawModelDataInput);
            
        
            
                $this->processFormNumber($rawModelDataInput);
            
        
            
                $this->processFormCreationDate($rawModelDataInput);
            
        
            
                $this->processFormCompletionDate($rawModelDataInput);
            
        
            
                $this->processFormTypeCode($rawModelDataInput);
            
        
            
                $this->processFormDataTypeCode($rawModelDataInput);
            
        
            
                $this->processFormData($rawModelDataInput);
            
        
            
                $this->processFormDataGuid($rawModelDataInput);
            
        
            
                $this->processFormSignature($rawModelDataInput);
            
        
            
                $this->processFormCoverageId($rawModelDataInput);
            
        

        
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
             * Get the value of formID.
             *
             * 
             *
             * @return string
             */
            public function getFormId()
                : string
            {
                

                return $this->formId;
            }

            

            /**
             * Extract the value, perform validations and set the property formId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formID', $modelData) ? $modelData['formID'] : $this->formId;

                

                $this->formId = $this->validateFormId($value, $modelData);
            }

            /**
             * Execute all validators for the property formId
             */
            protected function validateFormId($value, array $modelData)
            {
                
                    

if (!array_key_exists('formID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formName.
             *
             * 
             *
             * @return string
             */
            public function getFormName()
                : string
            {
                

                return $this->formName;
            }

            

            /**
             * Extract the value, perform validations and set the property formName
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormName(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formName', $modelData) ? $modelData['formName'] : $this->formName;

                

                $this->formName = $this->validateFormName($value, $modelData);
            }

            /**
             * Execute all validators for the property formName
             */
            protected function validateFormName($value, array $modelData)
            {
                
                    

if (!array_key_exists('formName', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formName',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formName',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formNumber.
             *
             * 
             *
             * @return string|null
             */
            public function getFormNumber()
                : ?string
            {
                

                return $this->formNumber;
            }

            

            /**
             * Extract the value, perform validations and set the property formNumber
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormNumber(array $modelData): void
            {
                
                    
                        if (!array_key_exists('formNumber', $modelData) && $this->formNumber === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('formNumber', $modelData) ? $modelData['formNumber'] : $this->formNumber;

                

                $this->formNumber = $this->validateFormNumber($value, $modelData);
            }

            /**
             * Execute all validators for the property formNumber
             */
            protected function validateFormNumber($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formNumber',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formCreationDate.
             *
             * 
             *
             * @return string
             */
            public function getFormCreationDate()
                : string
            {
                

                return $this->formCreationDate;
            }

            

            /**
             * Extract the value, perform validations and set the property formCreationDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormCreationDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formCreationDate', $modelData) ? $modelData['formCreationDate'] : $this->formCreationDate;

                

                $this->formCreationDate = $this->validateFormCreationDate($value, $modelData);
            }

            /**
             * Execute all validators for the property formCreationDate
             */
            protected function validateFormCreationDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('formCreationDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formCreationDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formCreationDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formCompletionDate.
             *
             * 
             *
             * @return string
             */
            public function getFormCompletionDate()
                : string
            {
                

                return $this->formCompletionDate;
            }

            

            /**
             * Extract the value, perform validations and set the property formCompletionDate
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormCompletionDate(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formCompletionDate', $modelData) ? $modelData['formCompletionDate'] : $this->formCompletionDate;

                

                $this->formCompletionDate = $this->validateFormCompletionDate($value, $modelData);
            }

            /**
             * Execute all validators for the property formCompletionDate
             */
            protected function validateFormCompletionDate($value, array $modelData)
            {
                
                    

if (!array_key_exists('formCompletionDate', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formCompletionDate',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formCompletionDate',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getFormTypeCode()
                : string
            {
                

                return $this->formTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property formTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formTypeCode', $modelData) ? $modelData['formTypeCode'] : $this->formTypeCode;

                

                $this->formTypeCode = $this->validateFormTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property formTypeCode
             */
            protected function validateFormTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('formTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Application',
   'BeneficiaryDesignation',
   'CoverageOutline',
   'DependentStatusDeclaration',
   'Disclosure',
   'EmployeeConsent',
   'EnrollmentConfirmation',
   'LeaveAuthorization',
   'PaidTimeOffAuthorization',
   'PaymentAuthorization',
   'Replacement',
   'SpousalConsent',
   'Other',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'formTypeCode',
  1 => 
  array (
    0 => 'Application',
    1 => 'BeneficiaryDesignation',
    2 => 'CoverageOutline',
    3 => 'DependentStatusDeclaration',
    4 => 'Disclosure',
    5 => 'EmployeeConsent',
    6 => 'EnrollmentConfirmation',
    7 => 'LeaveAuthorization',
    8 => 'PaidTimeOffAuthorization',
    9 => 'PaymentAuthorization',
    10 => 'Replacement',
    11 => 'SpousalConsent',
    12 => 'Other',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formDataTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getFormDataTypeCode()
                : string
            {
                

                return $this->formDataTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property formDataTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormDataTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formDataTypeCode', $modelData) ? $modelData['formDataTypeCode'] : $this->formDataTypeCode;

                

                $this->formDataTypeCode = $this->validateFormDataTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property formDataTypeCode
             */
            protected function validateFormDataTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('formDataTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formDataTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formDataTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'PDF',
   'Image',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'formDataTypeCode',
  1 => 
  array (
    0 => 'PDF',
    1 => 'Image',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formData.
             *
             * 
             *
             * @return int[]|null
             */
            public function getFormData()
                : ?array
            {
                

                return $this->formData;
            }

            

            /**
             * Extract the value, perform validations and set the property formData
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormData(array $modelData): void
            {
                
                    
                        if (!array_key_exists('formData', $modelData) && $this->formData === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('formData', $modelData) ? $modelData['formData'] : $this->formData;

                

                $this->formData = $this->validateFormData($value, $modelData);
            }

            /**
             * Execute all validators for the property formData
             */
            protected function validateFormData($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formData',
  1 => 'array',
)));
}

                
                    $this->validateFormData_ArrayItem_68ae5ff5e6ab0($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of formDataGUID.
             *
             * 
             *
             * @return string|null
             */
            public function getFormDataGuid()
                : ?string
            {
                

                return $this->formDataGuid;
            }

            

            /**
             * Extract the value, perform validations and set the property formDataGuid
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormDataGuid(array $modelData): void
            {
                
                    
                        if (!array_key_exists('formDataGUID', $modelData) && $this->formDataGuid === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('formDataGUID', $modelData) ? $modelData['formDataGUID'] : $this->formDataGuid;

                

                $this->formDataGuid = $this->validateFormDataGuid($value, $modelData);
            }

            /**
             * Execute all validators for the property formDataGuid
             */
            protected function validateFormDataGuid($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formDataGUID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of formSignature.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayformSignature68ae5ff5e6bd4[]|null
             */
            public function getFormSignature()
                : ?array
            {
                

                return $this->formSignature;
            }

            

            /**
             * Extract the value, perform validations and set the property formSignature
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormSignature(array $modelData): void
            {
                
                    
                        if (!array_key_exists('formSignature', $modelData) && $this->formSignature === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('formSignature', $modelData) ? $modelData['formSignature'] : $this->formSignature;

                

                $this->formSignature = $this->validateFormSignature($value, $modelData);
            }

            /**
             * Execute all validators for the property formSignature
             */
            protected function validateFormSignature($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formSignature',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'formSignature',
  1 => 0,
)));
}

                
                    $this->validateFormSignature_ArrayItem_68ae5ff5e6ff3($value, $modelData);
                

                return $value;
            }
        
    
        
            /**
             * Get the value of formCoverageID.
             *
             * 
             *
             * @return string[]
             */
            public function getFormCoverageId()
                : array
            {
                

                return $this->formCoverageId;
            }

            

            /**
             * Extract the value, perform validations and set the property formCoverageId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFormCoverageId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('formCoverageID', $modelData) ? $modelData['formCoverageID'] : $this->formCoverageId;

                

                $this->formCoverageId = $this->validateFormCoverageId($value, $modelData);
            }

            /**
             * Execute all validators for the property formCoverageId
             */
            protected function validateFormCoverageId($value, array $modelData)
            {
                
                    

if (!array_key_exists('formCoverageID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'formCoverageID',
)));
}

                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'formCoverageID',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 1) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'formCoverageID',
  1 => 1,
)));
}

                
                    $this->validateFormCoverageId_ArrayItem_68ae5ff5e70c8($value, $modelData);
                

                return $value;
            }
        
    

    private function validateFormData_ArrayItem_68ae5ff5e6ab0(&$value, $modelData): void {
                    $invalidItems_64ab8e1b4c10e3da649ed9e4c5a4c4b4 = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_64ab8e1b4c10e3da649ed9e4c5a4c4b4, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            

            
                

if (!is_int($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array formData',
  1 => 'int',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_64ab8e1b4c10e3da649ed9e4c5a4c4b4[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_64ab8e1b4c10e3da649ed9e4c5a4c4b4[$index])
                ? $invalidItems_64ab8e1b4c10e3da649ed9e4c5a4c4b4[$index][] = $e
                : $invalidItems_64ab8e1b4c10e3da649ed9e4c5a4c4b4[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_64ab8e1b4c10e3da649ed9e4c5a4c4b4);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'formData',
  1 => $invalidItems_64ab8e1b4c10e3da649ed9e4c5a4c4b4,
)));
                    }
                }

private function validateFormSignature_ArrayItem_68ae5ff5e6ff3(&$value, $modelData): void {
                    $invalidItems_a5070d6e575af7c080102425eea0567a = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_a5070d6e575af7c080102425eea0567a, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayformSignature68ae5ff5e6bd4($value) : $value;
    } catch (\Exception $instantiationException) {
        
            
                foreach($instantiationException->getErrors() as $nestedValidationError) {
                    $this->_errorRegistry->addError($nestedValidationError);
                }
            
        

        
            return $instantiationException;
        
    }
})($value)
;

            
                

if (!is_object($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array formSignature',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayformSignature68ae5ff5e6bd4)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array formSignature',
  1 => 'LDExBEM_2020240913_ItemofarrayformSignature68ae5ff5e6bd4',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_a5070d6e575af7c080102425eea0567a[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_a5070d6e575af7c080102425eea0567a[$index])
                ? $invalidItems_a5070d6e575af7c080102425eea0567a[$index][] = $e
                : $invalidItems_a5070d6e575af7c080102425eea0567a[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_a5070d6e575af7c080102425eea0567a);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'formSignature',
  1 => $invalidItems_a5070d6e575af7c080102425eea0567a,
)));
                    }
                }

private function validateFormCoverageId_ArrayItem_68ae5ff5e70c8(&$value, $modelData): void {
                    $invalidItems_f75abb189eee192b8d035289c904a99b = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_f75abb189eee192b8d035289c904a99b, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            

            
                

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'item of array formCoverageID',
  1 => 'string',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_f75abb189eee192b8d035289c904a99b[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_f75abb189eee192b8d035289c904a99b[$index])
                ? $invalidItems_f75abb189eee192b8d035289c904a99b[$index][] = $e
                : $invalidItems_f75abb189eee192b8d035289c904a99b[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_f75abb189eee192b8d035289c904a99b);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'formCoverageID',
  1 => $invalidItems_f75abb189eee192b8d035289c904a99b,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
