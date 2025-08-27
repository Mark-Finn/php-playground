<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarrayworkSchedule68ae5ff5df871

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarrayworkSchedule68ae5ff5df871 implements JSONModelInterface
{
    

    
        /** @var string|null */
        protected $workShiftCode;
    
        /** @var string */
        protected $workScheduleTypeCode;
    
        /** @var float|null */
        protected $weeklyWorkedHoursQuantity;
    
        /** @var float|null */
        protected $sundayWorkedHoursQuantity;
    
        /** @var float|null */
        protected $mondayWorkedHoursQuantity;
    
        /** @var float|null */
        protected $tuesdayWorkedHoursQuantity;
    
        /** @var float|null */
        protected $wednesdayWorkedHoursQuantity;
    
        /** @var float|null */
        protected $thursdayWorkedHoursQuantity;
    
        /** @var float|null */
        protected $fridayWorkedHoursQuantity;
    
        /** @var float|null */
        protected $saturdayWorkedHoursQuantity;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarrayworkSchedule68ae5ff5df871 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processWorkShiftCode($rawModelDataInput);
            
        
            
                $this->processWorkScheduleTypeCode($rawModelDataInput);
            
        
            
                $this->processWeeklyWorkedHoursQuantity($rawModelDataInput);
            
        
            
                $this->processSundayWorkedHoursQuantity($rawModelDataInput);
            
        
            
                $this->processMondayWorkedHoursQuantity($rawModelDataInput);
            
        
            
                $this->processTuesdayWorkedHoursQuantity($rawModelDataInput);
            
        
            
                $this->processWednesdayWorkedHoursQuantity($rawModelDataInput);
            
        
            
                $this->processThursdayWorkedHoursQuantity($rawModelDataInput);
            
        
            
                $this->processFridayWorkedHoursQuantity($rawModelDataInput);
            
        
            
                $this->processSaturdayWorkedHoursQuantity($rawModelDataInput);
            
        

        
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
             * Get the value of workShiftCode.
             *
             * 
             *
             * @return string|null
             */
            public function getWorkShiftCode()
                : ?string
            {
                

                return $this->workShiftCode;
            }

            

            /**
             * Extract the value, perform validations and set the property workShiftCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processWorkShiftCode(array $modelData): void
            {
                
                    
                        if (!array_key_exists('workShiftCode', $modelData) && $this->workShiftCode === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('workShiftCode', $modelData) ? $modelData['workShiftCode'] : $this->workShiftCode;

                

                $this->workShiftCode = $this->validateWorkShiftCode($value, $modelData);
            }

            /**
             * Execute all validators for the property workShiftCode
             */
            protected function validateWorkShiftCode($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'workShiftCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'First',
   'Second',
   'Third',
   'Fixed',
   'On-Call',
   'Rotate',
   'Split',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'workShiftCode',
  1 => 
  array (
    0 => 'First',
    1 => 'Second',
    2 => 'Third',
    3 => 'Fixed',
    4 => 'On-Call',
    5 => 'Rotate',
    6 => 'Split',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of workScheduleTypeCode.
             *
             * 
             *
             * @return string
             */
            public function getWorkScheduleTypeCode()
                : string
            {
                

                return $this->workScheduleTypeCode;
            }

            

            /**
             * Extract the value, perform validations and set the property workScheduleTypeCode
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processWorkScheduleTypeCode(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('workScheduleTypeCode', $modelData) ? $modelData['workScheduleTypeCode'] : $this->workScheduleTypeCode;

                

                $this->workScheduleTypeCode = $this->validateWorkScheduleTypeCode($value, $modelData);
            }

            /**
             * Execute all validators for the property workScheduleTypeCode
             */
            protected function validateWorkScheduleTypeCode($value, array $modelData)
            {
                
                    

if (!array_key_exists('workScheduleTypeCode', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'workScheduleTypeCode',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'workScheduleTypeCode',
  1 => 'string',
)));
}

                
                    

if (!in_array($value, array (
   'Weekly',
   'Holiday',
   'Overtime',
), true)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\EnumException($value ?? null, ...array (
  0 => 'workScheduleTypeCode',
  1 => 
  array (
    0 => 'Weekly',
    1 => 'Holiday',
    2 => 'Overtime',
  ),
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of weeklyWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getWeeklyWorkedHoursQuantity()
                : ?float
            {
                

                return $this->weeklyWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property weeklyWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processWeeklyWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('weeklyWorkedHoursQuantity', $modelData) && $this->weeklyWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('weeklyWorkedHoursQuantity', $modelData) ? $modelData['weeklyWorkedHoursQuantity'] : $this->weeklyWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->weeklyWorkedHoursQuantity = $this->validateWeeklyWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property weeklyWorkedHoursQuantity
             */
            protected function validateWeeklyWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'weeklyWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of sundayWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getSundayWorkedHoursQuantity()
                : ?float
            {
                

                return $this->sundayWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property sundayWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSundayWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('sundayWorkedHoursQuantity', $modelData) && $this->sundayWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('sundayWorkedHoursQuantity', $modelData) ? $modelData['sundayWorkedHoursQuantity'] : $this->sundayWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->sundayWorkedHoursQuantity = $this->validateSundayWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property sundayWorkedHoursQuantity
             */
            protected function validateSundayWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'sundayWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of mondayWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getMondayWorkedHoursQuantity()
                : ?float
            {
                

                return $this->mondayWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property mondayWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processMondayWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('mondayWorkedHoursQuantity', $modelData) && $this->mondayWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('mondayWorkedHoursQuantity', $modelData) ? $modelData['mondayWorkedHoursQuantity'] : $this->mondayWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->mondayWorkedHoursQuantity = $this->validateMondayWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property mondayWorkedHoursQuantity
             */
            protected function validateMondayWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'mondayWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of tuesdayWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getTuesdayWorkedHoursQuantity()
                : ?float
            {
                

                return $this->tuesdayWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property tuesdayWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processTuesdayWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('tuesdayWorkedHoursQuantity', $modelData) && $this->tuesdayWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('tuesdayWorkedHoursQuantity', $modelData) ? $modelData['tuesdayWorkedHoursQuantity'] : $this->tuesdayWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->tuesdayWorkedHoursQuantity = $this->validateTuesdayWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property tuesdayWorkedHoursQuantity
             */
            protected function validateTuesdayWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'tuesdayWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of wednesdayWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getWednesdayWorkedHoursQuantity()
                : ?float
            {
                

                return $this->wednesdayWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property wednesdayWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processWednesdayWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('wednesdayWorkedHoursQuantity', $modelData) && $this->wednesdayWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('wednesdayWorkedHoursQuantity', $modelData) ? $modelData['wednesdayWorkedHoursQuantity'] : $this->wednesdayWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->wednesdayWorkedHoursQuantity = $this->validateWednesdayWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property wednesdayWorkedHoursQuantity
             */
            protected function validateWednesdayWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'wednesdayWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of thursdayWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getThursdayWorkedHoursQuantity()
                : ?float
            {
                

                return $this->thursdayWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property thursdayWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processThursdayWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('thursdayWorkedHoursQuantity', $modelData) && $this->thursdayWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('thursdayWorkedHoursQuantity', $modelData) ? $modelData['thursdayWorkedHoursQuantity'] : $this->thursdayWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->thursdayWorkedHoursQuantity = $this->validateThursdayWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property thursdayWorkedHoursQuantity
             */
            protected function validateThursdayWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'thursdayWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of fridayWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getFridayWorkedHoursQuantity()
                : ?float
            {
                

                return $this->fridayWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property fridayWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processFridayWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('fridayWorkedHoursQuantity', $modelData) && $this->fridayWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('fridayWorkedHoursQuantity', $modelData) ? $modelData['fridayWorkedHoursQuantity'] : $this->fridayWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->fridayWorkedHoursQuantity = $this->validateFridayWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property fridayWorkedHoursQuantity
             */
            protected function validateFridayWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'fridayWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of saturdayWorkedHoursQuantity.
             *
             * 
             *
             * @return float|null
             */
            public function getSaturdayWorkedHoursQuantity()
                : ?float
            {
                

                return $this->saturdayWorkedHoursQuantity;
            }

            

            /**
             * Extract the value, perform validations and set the property saturdayWorkedHoursQuantity
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processSaturdayWorkedHoursQuantity(array $modelData): void
            {
                
                    
                        if (!array_key_exists('saturdayWorkedHoursQuantity', $modelData) && $this->saturdayWorkedHoursQuantity === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('saturdayWorkedHoursQuantity', $modelData) ? $modelData['saturdayWorkedHoursQuantity'] : $this->saturdayWorkedHoursQuantity;

                $value = is_int($value) ? (float) $value : $value;

                $this->saturdayWorkedHoursQuantity = $this->validateSaturdayWorkedHoursQuantity($value, $modelData);
            }

            /**
             * Execute all validators for the property saturdayWorkedHoursQuantity
             */
            protected function validateSaturdayWorkedHoursQuantity($value, array $modelData)
            {
                
                    

if (!is_float($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'saturdayWorkedHoursQuantity',
  1 => 'float',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
