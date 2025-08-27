<?php

// @codingStandardsIgnoreFile
// @codeCoverageIgnoreStart

declare(strict_types = 1);




    use PHPModelGenerator\Interfaces\JSONModelInterface;

    use PHPModelGenerator\Exception\ErrorRegistryException;


/**
 * Class LDExBEM_2020240913_ItemofarraycoverageQuestionAnswer68ae5ff5e4c89

 *

 * This is an auto-implemented class implemented by the php-json-schema-model-generator.
 * If you need to implement something in this class use inheritance. Else you will lose your changes if the classes
 * are re-generated.
 */
class LDExBEM_2020240913_ItemofarraycoverageQuestionAnswer68ae5ff5e4c89 implements JSONModelInterface
{
    

    
        /** @var string */
        protected $coverageQuestionAnswerId;
    
        /** @var string */
        protected $questionIdentifier;
    
        /** @var bool|null */
        protected $answerIndicator;
    
        /** @var string|null */
        protected $answerText;
    
        /** @var string */
        protected $answerPartyId;
    
        /** @var string|null */
        protected $coverageRiderId;
    
    /** @var array */
    protected $_rawModelDataInput = [];

    
        /** @var ErrorRegistryException Collect all validation errors */
        protected $_errorRegistry;
    

    /**
     * LDExBEM_2020240913_ItemofarraycoverageQuestionAnswer68ae5ff5e4c89 constructor.
     *
     * @param array $rawModelDataInput
     *
     * @throws ErrorRegistryException
     */
    public function __construct(array $rawModelDataInput = [])
    {
        
            $this->_errorRegistry = new ErrorRegistryException();
        

        

        

        
            
                $this->processCoverageQuestionAnswerId($rawModelDataInput);
            
        
            
                $this->processQuestionIdentifier($rawModelDataInput);
            
        
            
                $this->processAnswerIndicator($rawModelDataInput);
            
        
            
                $this->processAnswerText($rawModelDataInput);
            
        
            
                $this->processAnswerPartyId($rawModelDataInput);
            
        
            
                $this->processCoverageRiderId($rawModelDataInput);
            
        

        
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
             * Get the value of coverageQuestionAnswerID.
             *
             * 
             *
             * @return string
             */
            public function getCoverageQuestionAnswerId()
                : string
            {
                

                return $this->coverageQuestionAnswerId;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageQuestionAnswerId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageQuestionAnswerId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('coverageQuestionAnswerID', $modelData) ? $modelData['coverageQuestionAnswerID'] : $this->coverageQuestionAnswerId;

                

                $this->coverageQuestionAnswerId = $this->validateCoverageQuestionAnswerId($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageQuestionAnswerId
             */
            protected function validateCoverageQuestionAnswerId($value, array $modelData)
            {
                
                    

if (!array_key_exists('coverageQuestionAnswerID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'coverageQuestionAnswerID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageQuestionAnswerID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of questionIdentifier.
             *
             * 
             *
             * @return string
             */
            public function getQuestionIdentifier()
                : string
            {
                

                return $this->questionIdentifier;
            }

            

            /**
             * Extract the value, perform validations and set the property questionIdentifier
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processQuestionIdentifier(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('questionIdentifier', $modelData) ? $modelData['questionIdentifier'] : $this->questionIdentifier;

                

                $this->questionIdentifier = $this->validateQuestionIdentifier($value, $modelData);
            }

            /**
             * Execute all validators for the property questionIdentifier
             */
            protected function validateQuestionIdentifier($value, array $modelData)
            {
                
                    

if (!array_key_exists('questionIdentifier', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'questionIdentifier',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'questionIdentifier',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of answerIndicator.
             *
             * 
             *
             * @return bool|null
             */
            public function getAnswerIndicator()
                : ?bool
            {
                

                return $this->answerIndicator;
            }

            

            /**
             * Extract the value, perform validations and set the property answerIndicator
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processAnswerIndicator(array $modelData): void
            {
                
                    
                        if (!array_key_exists('answerIndicator', $modelData) && $this->answerIndicator === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('answerIndicator', $modelData) ? $modelData['answerIndicator'] : $this->answerIndicator;

                

                $this->answerIndicator = $this->validateAnswerIndicator($value, $modelData);
            }

            /**
             * Execute all validators for the property answerIndicator
             */
            protected function validateAnswerIndicator($value, array $modelData)
            {
                
                    

if (!is_bool($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'answerIndicator',
  1 => 'bool',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of answerText.
             *
             * 
             *
             * @return string|null
             */
            public function getAnswerText()
                : ?string
            {
                

                return $this->answerText;
            }

            

            /**
             * Extract the value, perform validations and set the property answerText
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processAnswerText(array $modelData): void
            {
                
                    
                        if (!array_key_exists('answerText', $modelData) && $this->answerText === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('answerText', $modelData) ? $modelData['answerText'] : $this->answerText;

                

                $this->answerText = $this->validateAnswerText($value, $modelData);
            }

            /**
             * Execute all validators for the property answerText
             */
            protected function validateAnswerText($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'answerText',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of answerPartyID.
             *
             * 
             *
             * @return string
             */
            public function getAnswerPartyId()
                : string
            {
                

                return $this->answerPartyId;
            }

            

            /**
             * Extract the value, perform validations and set the property answerPartyId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processAnswerPartyId(array $modelData): void
            {
                
                    
                

                $value = array_key_exists('answerPartyID', $modelData) ? $modelData['answerPartyID'] : $this->answerPartyId;

                

                $this->answerPartyId = $this->validateAnswerPartyId($value, $modelData);
            }

            /**
             * Execute all validators for the property answerPartyId
             */
            protected function validateAnswerPartyId($value, array $modelData)
            {
                
                    

if (!array_key_exists('answerPartyID', $modelData)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Object\RequiredValueException($value ?? null, ...array (
  0 => 'answerPartyID',
)));
}

                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'answerPartyID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    
        
            /**
             * Get the value of coverageRiderID.
             *
             * 
             *
             * @return string|null
             */
            public function getCoverageRiderId()
                : ?string
            {
                

                return $this->coverageRiderId;
            }

            

            /**
             * Extract the value, perform validations and set the property coverageRiderId
             *
             * @param array $modelData
             *
             * @throws ErrorRegistryException
             */
            protected function processCoverageRiderId(array $modelData): void
            {
                
                    
                        if (!array_key_exists('coverageRiderID', $modelData) && $this->coverageRiderId === null) {
                            return;
                        }
                    
                

                $value = array_key_exists('coverageRiderID', $modelData) ? $modelData['coverageRiderID'] : $this->coverageRiderId;

                

                $this->coverageRiderId = $this->validateCoverageRiderId($value, $modelData);
            }

            /**
             * Execute all validators for the property coverageRiderId
             */
            protected function validateCoverageRiderId($value, array $modelData)
            {
                
                    

if (!is_string($value)) {
    $this->_errorRegistry->addError(new \PHPModelGenerator\Exception\Generic\InvalidTypeException($value ?? null, ...array (
  0 => 'coverageRiderID',
  1 => 'string',
)));
}

                

                return $value;
            }
        
    

    
}

// @codeCoverageIgnoreEnd
