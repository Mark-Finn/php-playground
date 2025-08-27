<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562 implements JSONModelInterface
{
    

    
        /** @var float|null */
        protected $scheduledHoursQuantity;
    
        /** @var string|null */
        protected $scheduledHoursFrequencyCode;
    
        /** @var float|null */
        protected $last12MonthsWorkHoursQuantity;
    
        /** @var float|null */
        protected $perWeekWorkedHoursQuantity;
    
        /** @var LDExBEM_2020240913_ItemofarrayworkSchedule68ae5ff5df871[]|null */
        protected $workSchedule;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_EmploymentSchedule68ae5ff5df562 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processScheduledHoursQuantity($rawModelDataInput);
            
        
            
                $this->processScheduledHoursFrequencyCode($rawModelDataInput);
            
        
            
                $this->processLast12MonthsWorkHoursQuantity($rawModelDataInput);
            
        
            
                $this->processPerWeekWorkedHoursQuantity($rawModelDataInput);
            
        
            
                $this->processWorkSchedule($rawModelDataInput);
            
        

        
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
             * Get the value of scheduledHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getScheduledHoursQuantity()
                : ?float
            {
                

                return $this->scheduledHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property scheduledHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processScheduledHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('scheduledHoursQuantity', $modelData) && $this->scheduledHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('scheduledHoursQuantity', $modelData) ? $modelData['scheduledHoursQuantity'] : $this->scheduledHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->scheduledHoursQuantity = $this->validateScheduledHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property scheduledHoursQuantity
             */
            protected function validateScheduledHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'scheduledHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of scheduledHoursFrequencyCode.
             *
             * 
             *
             * @return string|null
             */
            public function getScheduledHoursFrequencyCode()
                : ?string
            {
                

                return $this->scheduledHoursFrequencyCode;
            }

            

            /**
             * Extract the value, perform validations and set the property scheduledHoursFrequencyCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processScheduledHoursFrequencyCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('scheduledHoursFrequencyCode', $modelData) && $this->scheduledHoursFrequencyCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('scheduledHoursFrequencyCode', $modelData) ? $modelData['scheduledHoursFrequencyCode'] : $this->scheduledHoursFrequencyCode;

                

                $this->scheduledHoursFrequencyCode = $this->validateScheduledHoursFrequencyCode($value, $modelData);
            }

            /**
             * Execute all validators for the property scheduledHoursFrequencyCode
             */
            protected function validateScheduledHoursFrequencyCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'scheduledHoursFrequencyCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Annual',
   'Monthly',
   'Weekly',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'scheduledHoursFrequencyCode',
  1 => 
  array (
    0 => 'Annual',
    1 => 'Monthly',
    2 => 'Weekly',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of last12MonthsWorkHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getLast12MonthsWorkHoursQuantity()
                : ?float
            {
                

                return $this->last12MonthsWorkHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property last12MonthsWorkHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processLast12MonthsWorkHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('last12MonthsWorkHoursQuantity', $modelData) && $this->last12MonthsWorkHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('last12MonthsWorkHoursQuantity', $modelData) ? $modelData['last12MonthsWorkHoursQuantity'] : $this->last12MonthsWorkHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->last12MonthsWorkHoursQuantity = $this->validateLast12MonthsWorkHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property last12MonthsWorkHoursQuantity
             */
            protected function validateLast12MonthsWorkHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'last12MonthsWorkHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of perWeekWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getPerWeekWorkedHoursQuantity()
                : ?float
            {
                

                return $this->perWeekWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property perWeekWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processPerWeekWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('perWeekWorkedHoursQuantity', $modelData) && $this->perWeekWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('perWeekWorkedHoursQuantity', $modelData) ? $modelData['perWeekWorkedHoursQuantity'] : $this->perWeekWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->perWeekWorkedHoursQuantity = $this->validatePerWeekWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property perWeekWorkedHoursQuantity
             */
            protected function validatePerWeekWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'perWeekWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of workSchedule.
             *
             * 
             *
             * @return LDExBEM_2020240913_ItemofarrayworkSchedule68ae5ff5df871[]|null
             */
            public function getWorkSchedule()
                : ?array
            {
                

                return $this->workSchedule;
            }

            

            /**
             * Extract the value, perform validations and set the property workSchedule
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processWorkSchedule(array $modelData): void
            {
                
                    
                        if (!array_key_exists('workSchedule', $modelData) && $this->workSchedule === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('workSchedule', $modelData) ? $modelData['workSchedule'] : $this->workSchedule;

                

                $this->workSchedule = $this->validateWorkSchedule($value, $modelData);
            }

            /**
             * Execute all validators for the property workSchedule
             */
            protected function validateWorkSchedule($value, array $modelData)
            {
                
                    

if (!is_array($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'workSchedule',
  1 => 'array',
)));
}

                
                    

if (is_array($value) && count($value) < 0) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\MinItemsException($value ?? null, ...array (
  0 => 'workSchedule',
  1 => 0,
)));
}

                
                    $this->validateWorkSchedule_ArrayItem_68ae5ff5dfd61($value, $modelData);
                

                return $value;
            }
        
    

    private function validateWorkSchedule_ArrayItem_68ae5ff5dfd61(&$value, $modelData): void {
                    $invalidItems_5d4d2f6c4bd0c7c8b587f729528aa8ac = [];
                    
                    if (is_array($value) && (function (&$items) use (&$invalidItems_5d4d2f6c4bd0c7c8b587f729528aa8ac, $modelData) {
    
        $originalErrorRegistry = $this->_errorRegistry;
    

    foreach ($items as $index => &$value) {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        try {
            $value = (function ($value) {
    try {
        return is_array($value) ? new LDExBEM_2020240913_ItemofarrayworkSchedule68ae5ff5df871($value) : $value;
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
  0 => 'item of array workSchedule',
  1 => 'object',
)));
}

            
                

if (is_object($value) && !($value instanceof \Exception) && !($value instanceof LDExBEM_2020240913_ItemofarrayworkSchedule68ae5ff5df871)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\InvalidInstanceOfException($value ?? null, ...array (
  0 => 'item of array workSchedule',
  1 => 'LDExBEM_2020240913_ItemofarrayworkSchedule68ae5ff5df871',
)));
}

            

            
                if ($this->_errorRegistry->getErrors()) {
                    $invalidItems_5d4d2f6c4bd0c7c8b587f729528aa8ac[$index] = $this->_errorRegistry->getErrors();
                }
            
        } catch (\Exception $e) {
            // collect all errors concerning invalid items
            isset($invalidItems_5d4d2f6c4bd0c7c8b587f729528aa8ac[$index])
                ? $invalidItems_5d4d2f6c4bd0c7c8b587f729528aa8ac[$index][] = $e
                : $invalidItems_5d4d2f6c4bd0c7c8b587f729528aa8ac[$index] = [$e];
        }
    }

    
        $this->_errorRegistry = $originalErrorRegistry;
    

    return !empty($invalidItems_5d4d2f6c4bd0c7c8b587f729528aa8ac);
})($value)) {
                        $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Arrays\InvalidItemException($value ?? null, ...array (
  0 => 'workSchedule',
  1 => $invalidItems_5d4d2f6c4bd0c7c8b587f729528aa8ac,
)));
                    }
                }


}

// @codeCoverageIgnoreEnd
