<?php

declare(strict_types=1);

namespace hoku\core\api\form\types;

use hoku\core\api\form\Form;
use pocketmine\form\FormValidationException;

class CustomForm extends Form {

    private array $labelMap = [];

    /** @param callable|null $callable */
    public function __construct(?callable $callable) {
        parent::__construct($callable);
        $this->data["type"] = "custom_form";
        $this->data["title"] = "";
        $this->data["content"] = [];
    }

    /**
     * Data processing, nothing more.
     *
     * @param $data
     * @return void
     */
    public function processData(&$data) : void {
        if($data !== null && !is_array($data)) {
            throw new FormValidationException("Expected an array response, got " . gettype($data));
        }
        
        if(is_array($data)) {
            if(count($data) !== count($this->validationMethods)) {
                throw new FormValidationException("Expected an array response with the size " . count($this->validationMethods) . ", got " . count($data));
            }
            
            $new = [];
            foreach($data as $i => $v){
                $validationMethod = $this->validationMethods[$i] ?? null;
                if($validationMethod === null) {
                    throw new FormValidationException("Invalid element " . $i);
                }
                
                if(!$validationMethod($v)) {
                    throw new FormValidationException("Invalid type given for element " . $this->labelMap[$i]);
                }
                
                $new[$this->labelMap[$i]] = $v;
            }
            
            $data = $new;
        }
    }

    /**
     * Set the title of the form
     *
     * @param string $title
     * @return void
     */
    public function setTitle(string $title) : void {
        $this->data["title"] = $title;
    }

    /**
     * Get form's title.
     *
     * @return string
     */
    public function getTitle() : string {
        return $this->data["title"];
    }

    /**
     * Add label to the form (text).
     *
     * @param string $text
     * @param string|null $label
     * @return void
     */
    public function addLabel(string $text, ?string $label = null) : void {
        $this->addContent(["type" => "label", "text" => $text]);
        $this->labelMap[] = $label ?? count($this->labelMap);
        $this->validationMethods[] = static fn($v) => $v === null;
    }

    /**
     * Add a toggle button to the form.
     *
     * @param string $text
     * @param bool|null $default
     * @param string|null $label
     * @return void
     */
    public function addToggle(string $text, bool $default = null, ?string $label = null) : void {
        $content = ["type" => "toggle", "text" => $text];

        if ($default !== null) {
            $content["default"] = $default;
        }

        $this->addContent($content);
        $this->labelMap[] = $label ?? count($this->labelMap);
        $this->validationMethods[] = static fn($v) => is_bool($v);
    }

    /**
     * Add a slider to the form.
     *
     * @param string $text
     * @param int $min
     * @param int $max
     * @param int $step
     * @param int $default
     * @param string|null $label
     * @return void
     */
    public function addSlider(string $text, int $min, int $max, int $step = -1, int $default = -1, ?string $label = null) : void {
        $content = ["type" => "slider", "text" => $text, "min" => $min, "max" => $max];

        if ($step !== -1) {
            $content["step"] = $step;
        }

        if ($default !== -1) {
            $content["default"] = $default;
        }

        $this->addContent($content);
        $this->labelMap[] = $label ?? count($this->labelMap);
        $this->validationMethods[] = static fn($v) => (is_float($v) || is_int($v)) && $v >= $min && $v <= $max;
    }

    /**
     * Add a step slider to the form.
     *
     * @param string $text
     * @param array $steps
     * @param int $defaultIndex
     * @param string|null $label
     * @return void
     */
    public function addStepSlider(string $text, array $steps, int $defaultIndex = -1, ?string $label = null) : void {
        $content = ["type" => "step_slider", "text" => $text, "steps" => $steps];

        if ($defaultIndex !== -1) {
            $content["default"] = $defaultIndex;
        }

        $this->addContent($content);
        $this->labelMap[] = $label ?? count($this->labelMap);
        $this->validationMethods[] = static fn($v) => is_int($v) && isset($steps[$v]);
    }

    /**
     * Add a dropdown to the form.
     *
     * @param string $text
     * @param array $options
     * @param int|null $default
     * @param string|null $label
     * @return void
     */
    public function addDropdown(string $text, array $options, int $default = null, ?string $label = null) : void {
        $this->addContent(["type" => "dropdown", "text" => $text, "options" => $options, "default" => $default]);
        $this->labelMap[] = $label ?? count($this->labelMap);
        $this->validationMethods[] = static fn($v) => is_int($v) && isset($options[$v]);
    }

    /**
     * Create a user entry into the form.
     *
     * @param string $text
     * @param string $placeholder
     * @param string|null $default
     * @param string|null $label
     * @return void
     */
    public function addInput(string $text, string $placeholder = "", string $default = null, ?string $label = null) : void {
        $this->addContent(["type" => "input", "text" => $text, "placeholder" => $placeholder, "default" => $default]);
        $this->labelMap[] = $label ?? count($this->labelMap);
        $this->validationMethods[] = static fn($v) => is_string($v);
    }

    /**
     * Set content into the form.
     *
     * @param array $content
     * @return void
     */
    private function addContent(array $content) : void {
        $this->data["content"][] = $content;
    }
}
